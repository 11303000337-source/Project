<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Only allow customer and seller roles on the public login page.
        $role = request()->query('role', 'customer');
        if (!in_array($role, ['customer', 'seller'])) {
            $role = 'customer';
        }

        return view('auth.login', compact('role'));
    }

    public function showRegister()
    {
        // Only allow customer and seller by default on public register.
        $role = request()->query('role', 'customer');
        $allowed = ['customer', 'seller'];

        // Allow admin/delivery when visiting their dedicated register pages.
        if (request()->routeIs('admin.register') || request()->is('admin/register')) {
            $allowed[] = 'admin';
        }
        if (request()->routeIs('delivery.register') || request()->is('delivery/register')) {
            $allowed[] = 'delivery_staff';
        }

        if (!in_array($role, $allowed)) {
            $role = 'customer';
        }

        return view('auth.register', compact('role'));
    }

    public function login(Request $request)
    {
        $allowedRoles = ['customer', 'seller', 'admin', 'delivery_staff'];
        $allowAdmin = $request->routeIs('admin.login.submit') || $request->is('admin/login');
        $allowDelivery = $request->routeIs('delivery.login.submit') || $request->is('delivery/login');

        if (! $allowAdmin) {
            $allowedRoles = array_values(array_filter($allowedRoles, fn($r) => $r !== 'admin'));
        }
        if (! $allowDelivery) {
            $allowedRoles = array_values(array_filter($allowedRoles, fn($r) => $r !== 'delivery_staff'));
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in($allowedRoles)],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $roles = [$validated['role']];
        $record = null;
        $detectedRole = null;

        // Search only the requested role table first.
        foreach ($roles as $role) {
            [$table, $idColumn] = $this->resolveTableAndKey($role);
            $found = DB::table($table)
                ->where('email', $validated['email'])
                ->first();

            if ($found) {
                $record = $found;
                $detectedRole = $role;
                break;
            }
        }

        if (! $record) {
            Log::warning('Login failed: record not found', ['email' => $validated['email'], 'role' => $validated['role']]);
            return back()->withInput()->with('error', 'Invalid credentials.');
        }

        $passwordOk = false;
        try {
            $passwordOk = Hash::check($validated['password'], $record->password);
        } catch (\Throwable $e) {
            // Handle truncated bcrypt hashes (stored without $2y$12$ prefix)
            $stored = $record->password;
            
            // If it's 52 chars and doesn't start with $, it's likely truncated bcrypt
            if (!str_starts_with($stored, '$') && strlen($stored) === 52) {
                $candidate = '$2y$12$' . $stored;
                try {
                    $passwordOk = password_verify($validated['password'], $candidate);
                } catch (\Throwable $e2) {
                    // Ignore - continue to fallback
                }
            }
            
            // If still no match and it's plaintext, accept it
            if (!$passwordOk && hash_equals($stored, $validated['password'])) {
                $passwordOk = true;
            }
            
            // Re-hash the password for future logins
            if ($passwordOk) {
                [$table, $idColumn] = $this->resolveTableAndKey($detectedRole);
                try {
                    DB::table($table)
                        ->where($idColumn, $record->{$idColumn})
                        ->update(['password' => Hash::make($validated['password']), 'updated_at' => now()]);
                } catch (\Throwable $hashError) {
                    // Silently fail password update - don't break login
                }
            }
        }

        if (! $passwordOk) {
            Log::warning('Login failed: bad password', ['email' => $validated['email'], 'role' => $detectedRole]);
            return back()->withInput()->with('error', 'Invalid credentials.');
        }

        if (($record->status ?? 'active') !== 'active') {
            Log::info('Login blocked: inactive account', ['email' => $validated['email'], 'role' => $detectedRole]);
            return back()->withInput()->with('error', 'This account is currently inactive.');
        }

        [$table, $idColumn] = $this->resolveTableAndKey($detectedRole);
        $displayName = trim(($record->first_name ?? '') . ' ' . ($record->last_name ?? '')) ?: ($record->name ?? '');

        // Regenerate the session ID on login to prevent fixation and ensure the auth session is fresh.
        $request->session()->regenerate();
        $request->session()->put([
            'auth_role' => $detectedRole,
            'auth_id' => $record->{$idColumn},
            'auth_name' => $displayName,
        ]);

        // Ensure session is written before redirecting (some session drivers need explicit save)
        $request->session()->save();

        // Log successful login and session snapshot to help debug persistence issues
        try {
            Log::info('Login successful', [
                'email' => $validated['email'] ?? ($record->email ?? null),
                'role' => $detectedRole,
                'id' => $record->{$idColumn} ?? null,
                'session' => $request->session()->all(),
            ]);
        } catch (\Throwable $e) {
            // Ensure logging doesn't break the request flow
            Log::error('Failed to log session data after login', ['error' => $e->getMessage()]);
        }

        if ($detectedRole === 'customer') {
            try {
                $this->mergeGuestCartIntoCustomer($request, (int) $record->{$idColumn});
            } catch (\Throwable $e) {
                // Don't break login if cart merge fails
                Log::error('Failed to merge guest cart', ['error' => $e->getMessage(), 'customer_id' => $record->{$idColumn}]);
            }
        }

        // Personalized success message for each role
        if ($detectedRole === 'seller') {
            return redirect()->route('seller.dashboard')->with('success', "Welcome back, {$displayName}!");
        }

        if ($detectedRole === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', "Welcome back, {$displayName}!");
        }

        if ($detectedRole === 'delivery_staff') {
            return redirect()->route('delivery.dashboard')->with('success', "Welcome back, {$displayName}!");
        }

        return redirect()->route('home')->with('success', "Welcome back, {$displayName}!");
    }

    public function register(Request $request)
    {
        // Determine which roles are allowed for this request.
        $allowedRoles = ['customer', 'seller'];
        if ($request->routeIs('admin.register.submit') || $request->is('admin/register')) {
            $allowedRoles[] = 'admin';
        }
        if ($request->routeIs('delivery.register.submit') || $request->is('delivery/register')) {
            $allowedRoles[] = 'delivery_staff';
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in($allowedRoles)],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'dob' => ['nullable', 'date'],
            'cid' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        [$table, $idColumn] = $this->resolveTableAndKey($validated['role']);

        $exists = DB::table($table)->where('email', $validated['email'])->exists();
        if ($exists) {
            return back()->withInput()->with('error', 'Email is already in use.');
        }

        if (!empty($validated['cid'])) {
            $cidExists = DB::table($table)->where('cid', $validated['cid'])->exists();
            if ($cidExists) {
                return back()->withInput()->with('error', 'CID is already in use.');
            }
        }

        $id = DB::table($table)->insertGetId([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'gender' => $validated['gender'],
            'DoB' => $validated['dob'] ?? null,
            'cid' => $validated['cid'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'],
            'password' => Hash::make($validated['password']),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $request->session()->put([
            'auth_role' => $validated['role'],
            'auth_id' => $id,
            'auth_name' => $validated['first_name'] . ' ' . $validated['last_name'],
        ]);

        // Ensure session is written before redirecting
        $request->session()->save();

        try {
            Log::info('Register successful', ['email' => $validated['email'], 'role' => $validated['role'], 'id' => $id, 'session' => $request->session()->all()]);
        } catch (\Throwable $e) {
            Log::error('Failed to log session data after register', ['error' => $e->getMessage()]);
        }

        if ($validated['role'] === 'customer') {
            try {
                $this->mergeGuestCartIntoCustomer($request, (int) $id);
            } catch (\Throwable $e) {
                // Don't break registration if cart merge fails
                Log::error('Failed to merge guest cart during registration', ['error' => $e->getMessage(), 'customer_id' => $id]);
            }
        }

        $message = 'Registration successful. You are now logged in.';
        if ($validated['role'] === 'seller') {
            return redirect()->route('seller.dashboard')->with('success', $message);
        }

        return redirect()->route('home')->with('success', $message);
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['auth_role', 'auth_id', 'auth_name']);
        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }

    /**
     * Redirect user to OAuth provider (Google)
     */
    public function redirectToOAuth($provider)
    {
        // Validate provider
        if (!in_array($provider, ['google'])) {
            return redirect()->route('auth.login')->with('error', 'Invalid OAuth provider.');
        }

        try {
            return \Laravel\Socialite\Facades\Socialite::driver($provider)->redirect();
        } catch (\Exception $e) {
            Log::error('OAuth redirect failed', ['provider' => $provider, 'error' => $e->getMessage()]);
            return redirect()->route('auth.login')->with('error', 'OAuth service temporarily unavailable.');
        }
    }

    /**
     * Handle OAuth callback from provider (Google)
     */
    public function handleOAuthCallback($provider)
    {
        // Validate provider
        if (!in_array($provider, ['google'])) {
            return redirect()->route('auth.login')->with('error', 'Invalid OAuth provider.');
        }

        try {
            $user = \Laravel\Socialite\Facades\Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            Log::warning('OAuth callback failed', ['provider' => $provider, 'error' => $e->getMessage()]);
            return redirect()->route('auth.login')->with('error', 'OAuth authentication failed. Please try again.');
        }

        // Try to find existing user by email
        $table = 'customers';
        $idColumn = 'customer_id';
        $record = DB::table($table)->where('email', $user->getEmail())->first();

        // If user doesn't exist, create them
        if (!$record) {
            try {
                $customerId = DB::table($table)->insertGetId([
                    'first_name' => $user->given_name ?? explode(' ', $user->name)[0] ?? 'User',
                    'last_name' => $user->family_name ?? (explode(' ', $user->name)[1] ?? ''),
                    'email' => $user->getEmail(),
                    'phone' => null,
                    'address' => 'Not provided',
                    'gender' => 'other',
                    'password' => Hash::make(bin2hex(random_bytes(16))), // Random password for OAuth users
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $record = DB::table($table)->where($idColumn, $customerId)->first();
                Log::info('New OAuth user created', ['email' => $user->getEmail(), 'provider' => $provider, 'id' => $customerId]);
            } catch (\Exception $e) {
                Log::error('Failed to create OAuth user', ['email' => $user->getEmail(), 'provider' => $provider, 'error' => $e->getMessage()]);
                return redirect()->route('auth.login')->with('error', 'Failed to create account. Please try again.');
            }
        }

        // Check if account is active
        if (($record->status ?? 'active') !== 'active') {
            Log::info('OAuth login blocked: inactive account', ['email' => $user->getEmail(), 'provider' => $provider]);
            return redirect()->route('auth.login')->with('error', 'Your account is currently inactive. Please contact support.');
        }

        // Create session for the user
        $displayName = trim(($record->first_name ?? '') . ' ' . ($record->last_name ?? '')) ?: ($record->name ?? 'User');

        // Regenerate session to prevent fixation attacks
        request()->session()->regenerate();
        request()->session()->put([
            'auth_role' => 'customer',
            'auth_id' => $record->{$idColumn},
            'auth_name' => $displayName,
        ]);

        // Save session
        request()->session()->save();

        Log::info('OAuth login successful', [
            'email' => $user->getEmail(),
            'provider' => $provider,
            'id' => $record->{$idColumn},
        ]);

        // Merge guest cart if any
        try {
            $this->mergeGuestCartIntoCustomer(request(), (int) $record->{$idColumn});
        } catch (\Throwable $e) {
            Log::error('Failed to merge guest cart during OAuth login', ['error' => $e->getMessage(), 'customer_id' => $record->{$idColumn}]);
        }

        return redirect()->route('home')->with('success', "Welcome, {$displayName}! Logged in with {$provider}.");
    }

    private function resolveTableAndKey(string $role): array
    {
        return match ($role) {
            'customer' => ['customers', 'customer_id'],
            'seller' => ['sellers', 'seller_id'],
            'admin' => ['admins', 'admin_id'],
            'delivery_staff' => ['delivery_staff', 'delivery_staff_id'],
        };
    }

    private function mergeGuestCartIntoCustomer(Request $request, int $customerId): void
    {
        $guestCart = $request->session()->get('guest_cart', []);
        if (empty($guestCart) || !is_array($guestCart)) {
            return;
        }

        $itemIds = array_map('intval', array_keys($guestCart));
        if (empty($itemIds)) {
            return;
        }

        $items = DB::table('items')
            ->whereIn('items_id', $itemIds)
            ->where('status', 'approved')
            ->get()
            ->keyBy('items_id');

        // Fetch ALL existing cart items in ONE query instead of looping
        $existingItems = DB::table('cart_items')
            ->where('customer_id', $customerId)
            ->whereIn('item_id', $itemIds)
            ->get()
            ->keyBy('item_id');

        foreach ($guestCart as $itemId => $quantity) {
            $itemId = (int) $itemId;
            $qty = max(1, (int) $quantity);
            
            // Skip if item doesn't exist or is not approved
            $item = $items->get($itemId);
            if (!$item || (int) $item->quantity <= 0) {
                continue;
            }

            $existing = $existingItems->get($itemId);
            $newQty = $qty + ($existing ? (int) $existing->quantity : 0);
            $newQty = min($newQty, (int) $item->quantity);

            if ($existing) {
                DB::table('cart_items')
                    ->where('customer_id', $customerId)
                    ->where('item_id', $itemId)
                    ->update(['quantity' => $newQty, 'updated_at' => now()]);
            } else {
                DB::table('cart_items')->insert([
                    'customer_id' => $customerId,
                    'item_id' => $itemId,
                    'quantity' => $newQty,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $request->session()->forget('guest_cart');
    }

}
