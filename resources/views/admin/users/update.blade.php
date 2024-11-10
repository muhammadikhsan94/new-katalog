@extends('admin.layouts.app')
@include('__partial.select2')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Update User</h3>
                <div class="card-tools">
                    <a href="{{ url('/admin/users') }}" class="btn btn-sm btn-pill btn-default"><i class="fas fa-arrow-left mr-2"></i> Back to Table</a>
                </div>
            </div>
            <div class="card-body">
                <form action="/admin/users/update" method="post" enctype="multipart/form-data" onsubmit="createAlert()">
                    {{ csrf_field() }}
                    <input type="hidden" name="id" value="{{ $user->id }}">
                    <div class="form-group">
                        <img src="{{ $user->photo }}" alt="photo-user" width="100px">
                        <input type="hidden" class="form-control" id="oldPhoto" value="{{ $user->photo }}" name="photo" placeholder="Old Photo">
                    </div>

                    <div class="form-group">
                        <label for="newPhoto" class="form-label">Photo</label>
                        <input type="file" class="form-control" id="newPhoto" name="newPhoto" placeholder="New Photo">
                    </div>

                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" value="{{ $user->username }}" name="username" placeholder="Username" disabled aria-disabled="true">
                    </div>
                    <div class="form-group">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" value="{{ $user->name }}" name="name" placeholder="Name">
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input class="form-control" type="email" id="email" name="email" placeholder="Email" rows="3" value="{{ $user->email }}"/>
                    </div>
                    <div class="form-group">
                        <label for="Address" class="form-label">Address</label>
                        <textarea class="form-control" id="Address" name="address" placeholder="Address" rows="3"> {{ $user->address }} </textarea>
                    </div>
                    <div class="form-group">
                        <label for="Role" class="form-label">Role</label>
                        <select id="Role" class="form-select mb-5" name="role" aria-label="Default select example" required>
                            <option value="{{ $user->role }}" selected>{{ ucfirst($user->role) }}</option>
                            <option value="customer">Customer</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    @if($user->a_koperasi == 1)
                    <div class="form-group">
                        <label for="Unit" class="form-label">Unit</label>
                        <select id="Unit" class="form-select mb-5" name="id_unit" aria-label="Default select example">
                            <option value="" selected disabled>Pilih</option>
                            @foreach ($unit as $item)
                                <option value="{{ $item->id }}" {{ $item->id == $user->id_unit ? 'selected' : '' }}>{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <hr>
                    <div class="row">
                        <div class="col">
                            <input type="hidden" name="password" value="{{ $user->password }}">
                            <div class="form-group">
                                <label for="new_password" class="form-label">New Password <small>(ignore if not change password)</small></label>
                                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="New Password">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label for="confirm_new_password" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirm_new_password" name="confirm_new_password" placeholder="Confirm New Password">
                            </div>
                        </div>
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
