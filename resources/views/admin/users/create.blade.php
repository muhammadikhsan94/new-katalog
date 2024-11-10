@extends('admin.layouts.app')
@include('__partial.select2')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Create User</h3>
                <div class="card-tools">
                    <a href="{{ url('/admin/users') }}" class="btn btn-sm btn-pill btn-default"><i class="fas fa-arrow-left mr-2"></i> Back to Table</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ url('/admin/users/store') }}" method="post" enctype="multipart/form-data" onsubmit="createAlert()">
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="photo" class="form-label">Photo</label>
                        <input type="file" class="form-control" id="photo" name="photo" placeholder="New Photo">
                    </div>

                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                    </div>
                    <div class="form-group">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Name" required>
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input class="form-control" type="email" id="email" name="email" placeholder="Email" rows="3" required>
                    </div>
                    <div class="form-group">
                        <label for="Address" class="form-label">Address</label>
                        <textarea class="form-control" id="Address" name="address" placeholder="Address" rows="3"></textarea>
                    </div>
                    {{-- <div class="form-group">
                        <label for="email_verified_at" class="form-label">Email Verified at</label>
                        <input class="form-control" id="email_verified_at" type="text" placeholder="-" aria-label="Disabled input email_verified_at" disabled>
                    </div> --}}
                    <div class="form-group">
                        <label for="new_password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="New Password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_new_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm New Password" required>
                    </div>

                    <div class="form-group">
                        <label for="Role" class="form-label">Role</label>
                        <select id="Role" class="form-select mb-5" name="role" aria-label="Default select example" required>
                            <option value="customer" selected>Customer</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="Unit" class="form-label">Unit</label>
                        <select id="Unit" class="form-select mb-5" name="id_unit" aria-label="Default select example">
                            <option value="" selected disabled>Pilih</option>
                            @foreach ($unit as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success float-right">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
