@extends('layouts.seller')

@section('title', 'Profile & Settings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Profile & Settings</h3>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card p-3">
            <h6 class="text-muted">Store Profile</h6>
            <p class="mb-1"><strong>Name:</strong> {{ $seller->first_name }} {{ $seller->last_name }}</p>
            <p class="mb-1"><strong>Email:</strong> {{ $seller->email }}</p>
            <p class="mb-1"><strong>Phone:</strong> {{ $seller->phone ?? 'N/A' }}</p>
            <p class="mb-1"><strong>Status:</strong> {{ ucfirst($seller->status) }}</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3">
            <h6 class="text-muted">Store Information</h6>
            <p class="mb-1"><strong>Address:</strong> {{ $seller->address ?? 'N/A' }}</p>
            <p class="mb-1"><strong>CID:</strong> {{ $seller->cid ?? 'N/A' }}</p>
            <p class="mb-1"><strong>Gender:</strong> {{ ucfirst($seller->gender ?? 'N/A') }}</p>
            <p class="mb-1"><strong>Dob:</strong> {{ $seller->DoB ? \Carbon\Carbon::parse($seller->DoB)->format('d/m/Y') : 'N/A' }}</p>
        </div>
    </div>
</div>

<div class="card p-4">
    <h5>Update Settings</h5>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('seller.settings.update') }}" class="row g-3 mt-2" id="sellerProfileForm">
        @csrf
        <div class="col-md-6">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $seller->first_name) }}" disabled>
            @error('first_name')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $seller->last_name) }}" disabled>
            @error('last_name')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $seller->email) }}" disabled>
            @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" placeholder="+975 ..." value="{{ old('phone', $seller->phone) }}" disabled>
            @error('phone')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="{{ old('address', $seller->address) }}" disabled>
            @error('address')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" disabled>
                <option value="">Select</option>
                <option value="male" {{ old('gender', $seller->gender) == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender', $seller->gender) == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender', $seller->gender) == 'other' ? 'selected' : '' }}>Other</option>
            </select>
            @error('gender')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">DoB</label>
            <input type="text" name="DoB" id="DoB" class="form-control" placeholder="dd/mm/yyyy" value="{{ old('DoB', $seller->DoB ? \Carbon\Carbon::parse($seller->DoB)->format('d/m/Y') : '') }}" disabled>
            @error('DoB')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <button type="button" id="editProfileButton" class="btn btn-primary">Edit Profile</button>
            <button type="submit" id="saveProfileButton" class="btn btn-success d-none">Save Profile</button>
            <button type="button" id="cancelEditButton" class="btn btn-secondary d-none">Cancel</button>
        </div>
    </form>
</div>

<script>
    const editBtn = document.getElementById('editProfileButton');
    const saveBtn = document.getElementById('saveProfileButton');
    const cancelBtn = document.getElementById('cancelEditButton');
    const form = document.getElementById('sellerProfileForm');

    function setFormDisabled(value) {
        form.querySelectorAll('input, select').forEach(el => {
            if (el.type !== 'hidden') el.disabled = value;
        });
    }

    editBtn.addEventListener('click', () => {
        setFormDisabled(false);
        editBtn.classList.add('d-none');
        saveBtn.classList.remove('d-none');
        cancelBtn.classList.remove('d-none');
    });

    cancelBtn.addEventListener('click', () => {
        setFormDisabled(true);
        editBtn.classList.remove('d-none');
        saveBtn.classList.add('d-none');
        cancelBtn.classList.add('d-none');
        form.reset();
    });

    form.addEventListener('submit', function(event) {
        const dobInput = document.getElementById('DoB');
        if (!dobInput) return;
        const value = dobInput.value.trim();
        const match = value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
        if (match) {
            const day = match[1];
            const month = match[2];
            const year = match[3];
            dobInput.value = `${year}-${month}-${day}`;
        }
    });

    // Default state input disabled
    setFormDisabled(true);
</script>
@endsection