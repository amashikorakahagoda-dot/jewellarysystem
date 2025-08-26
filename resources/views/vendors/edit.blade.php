@extends('layouts.admin')

@section('title', 'Edit Vendor')

@section('content')
<div class="container-fluid">
    <div class="inventory-header rounded" style="background-color: #000; color: #fff;">
        <h5 class="text-white mb-0">Edit Vendor</h5>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('admin.vendors.update', $vendor->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label" style="color:#ccc;">Vendor Name</label>
                    <input type="text" class="form-control form-control-sm custom-input" id="name" name="name" value="{{ old('name', $vendor->name) }}" required>
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="contact_person" class="form-label" style="color:#ccc;">Contact Person</label>
                    <input type="text" class="form-control form-control-sm custom-input" id="contact_person" name="contact_person" value="{{ old('contact_person', $vendor->contact_person) }}" required>
                    @error('contact_person')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label" style="color:#ccc;">Email Address</label>
                    <input type="email" class="form-control form-control-sm custom-input" id="email" name="email" value="{{ old('email', $vendor->email) }}" required>
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label" style="color:#ccc;">Phone Number</label>
                    <input type="text" class="form-control form-control-sm custom-input" id="phone" name="phone" value="{{ old('phone', $vendor->phone) }}">
                    @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.vendors.index') }}" class="btn" style="background-color:#1a2035; color:white; border:1px solid #444; margin-right:10px;">Cancel</a>
                    <button type="submit" class="btn" style="background-color:#ffc107; color:black;">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection