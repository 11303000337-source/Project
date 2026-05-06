@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
@php
    $selectedDzongkhags = json_decode($settings['delivery_available_dzongkhags'] ?? '[]', true) ?: [];
@endphp

<div class="container-fluid">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3">
                <div class="small text-muted">Users</div>
                <div class="h4 mb-0">{{ number_format($systemStats['users'] ?? 0) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <div class="small text-muted">Items</div>
                <div class="h4 mb-0">{{ number_format($systemStats['items'] ?? 0) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <div class="small text-muted">Reviews</div>
                <div class="h4 mb-0">{{ number_format($systemStats['reviews'] ?? 0) }}</div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3">1. General Settings</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Store / App Name</label>
                        <input type="text" name="store_name" class="form-control" value="{{ old('store_name', $settings['store_name'] ?? config('app.name')) }}" placeholder="My Store" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Logo Upload</label>
                        <input type="file" name="logo" class="form-control" accept="image/*" />
                        @if(!empty($settings['logo_url']))
                            <div class="mt-2">
                                <img src="{{ $settings['logo_url'] }}" alt="Logo" class="img-fluid" style="max-height:80px;" />
                            </div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Contact Email</label>
                        <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" placeholder="admin@example.com" />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $settings['phone_number'] ?? '') }}" placeholder="+975 17 123 456" />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Business Address</label>
                        <input type="text" name="business_address" class="form-control" value="{{ old('business_address', $settings['business_address'] ?? '') }}" placeholder="Thimphu, Bhutan" />
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3">2. Delivery Settings</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Default Delivery Fee</label>
                        <input type="number" step="0.01" name="default_delivery_fee" class="form-control" value="{{ old('default_delivery_fee', $settings['default_delivery_fee'] ?? '') }}" placeholder="100.00" />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Delivery Time Estimate</label>
                        <input type="text" name="delivery_time_estimate" class="form-control" value="{{ old('delivery_time_estimate', $settings['delivery_time_estimate'] ?? '') }}" placeholder="2-3 business days" />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Auto assign rider</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="auto_assign_rider" id="auto_assign_rider" @checked(old('auto_assign_rider', $settings['auto_assign_rider'] ?? 'off') === 'on')>
                            <label class="form-check-label" for="auto_assign_rider">Enable auto assignment</label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Delivery available Dzongkhags</label>
                        <select name="delivery_available_dzongkhags[]" class="form-select" multiple>
                            @foreach($deliveryDzongkhags as $dzongkhagId => $dzongkhagName)
                                <option value="{{ $dzongkhagId }}" @selected(in_array($dzongkhagId, old('delivery_available_dzongkhags', $selectedDzongkhags)))>{{ $dzongkhagName }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Hold Control / Command to select multiple delivery regions.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3">3. Payment Settings</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="cod_enabled" id="cod_enabled" @checked(old('cod_enabled', $settings['cod_enabled'] ?? 'off') === 'on')>
                            <label class="form-check-label" for="cod_enabled">Cash on Delivery</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="online_payment_enabled" id="online_payment_enabled" @checked(old('online_payment_enabled', $settings['online_payment_enabled'] ?? 'off') === 'on')>
                            <label class="form-check-label" for="online_payment_enabled">Online Payment</label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Bank Details</label>
                        <textarea name="bank_details" class="form-control" rows="3" placeholder="Bank name, branch, account number">{{ old('bank_details', $settings['bank_details'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3">4. Tax Settings</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">GST / Tax Percentage</label>
                        <input type="number" step="0.1" name="tax_percentage" class="form-control" value="{{ old('tax_percentage', $settings['tax_percentage'] ?? '') }}" placeholder="0.00" />
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch mt-4 pt-2">
                            <input class="form-check-input" type="checkbox" name="tax_enabled" id="tax_enabled" @checked(old('tax_enabled', $settings['tax_enabled'] ?? 'off') === 'on')>
                            <label class="form-check-label" for="tax_enabled">Enable tax</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3">5. Notification Settings</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="email_notifications" id="email_notifications" @checked(old('email_notifications', $settings['email_notifications'] ?? 'off') === 'on')>
                            <label class="form-check-label" for="email_notifications">Email notifications</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="order_notifications" id="order_notifications" @checked(old('order_notifications', $settings['order_notifications'] ?? 'off') === 'on')>
                            <label class="form-check-label" for="order_notifications">Order notifications</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="delivery_notifications" id="delivery_notifications" @checked(old('delivery_notifications', $settings['delivery_notifications'] ?? 'off') === 'on')>
                            <label class="form-check-label" for="delivery_notifications">Delivery notifications</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3">6. User Management</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Admin roles</label>
                        <textarea name="admin_roles" class="form-control" rows="3" placeholder="Admin, Super Admin">{{ old('admin_roles', $settings['admin_roles'] ?? '') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Staff permissions</label>
                        <textarea name="staff_permissions" class="form-control" rows="3" placeholder="View orders, Manage deliveries">{{ old('staff_permissions', $settings['staff_permissions'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3">7. Security Settings</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Change password</label>
                        <button type="button" id="togglePasswordSectionButton" class="btn btn-outline-secondary d-block">Update password</button>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch mt-4 pt-2">
                            <input class="form-check-input" type="checkbox" name="two_factor_auth" id="two_factor_auth" @checked(old('two_factor_auth', $settings['two_factor_auth'] ?? 'off') === 'on')>
                            <label class="form-check-label" for="two_factor_auth">Two-factor authentication</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Login activity</label>
                        <p class="text-muted">Track recent admin logins and suspicious access attempts from the security panel.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4 collapse" id="passwordSettingsSection">
            <div class="card-body">
                <h5 class="mb-3">Change Admin Password</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Current password</label>
                        <input type="password" name="current_password" class="form-control" autocomplete="current-password" />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">New password</label>
                        <input type="password" name="new_password" class="form-control" autocomplete="new-password" />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Confirm new password</label>
                        <input type="password" name="new_password_confirmation" class="form-control" autocomplete="new-password" />
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const passwordSection = document.getElementById('passwordSettingsSection');
        const toggleButton = document.getElementById('togglePasswordSectionButton');

        if (toggleButton && passwordSection) {
            toggleButton.addEventListener('click', function () {
                passwordSection.classList.toggle('show');
                toggleButton.textContent = passwordSection.classList.contains('show')
                    ? 'Hide password fields'
                    : 'Update password';
            });
        }
    });
</script>
@endsection