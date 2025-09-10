@extends('layouts.admin')

@section('title', 'Edit Vendor')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="inventory-header rounded py-3 px-4 mb-4" style="background-color: #000000ff; color: #fff;">
        <h4 class="mb-0">Edit Vendor</h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.vendors.update', $vendor->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Vendor Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Vendor Name</label>
                    <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $vendor->name) }}" placeholder="Enter vendor name" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Contact Person -->
                <div class="mb-3">
                    <label for="contact_person" class="form-label fw-semibold">Contact Person</label>
                    <input type="text" class="form-control form-control-sm @error('contact_person') is-invalid @enderror" id="contact_person" name="contact_person" value="{{ old('contact_person', $vendor->contact_person) }}" placeholder="Enter contact person" required>
                    @error('contact_person')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $vendor->email) }}" placeholder="Enter email address" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Phone Number</label>
                    <input type="text" class="form-control form-control-sm @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $vendor->phone) }}" placeholder="Enter phone number">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end mt-4 gap-2">
                    <a href="{{ route('admin.vendors.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-warning text-dark fw-semibold">Update Vendor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Smooth focus for inputs */
    .form-control:focus {
        border-color: #ffc107;
        box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
    }

    /* Card shadow effect */
    .card {
        border-radius: 0.75rem;
    }

    /* Label styling */
    .form-label {
        color: #333;
    }
</style>
@endsection
