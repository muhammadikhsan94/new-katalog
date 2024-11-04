@extends('admin.layouts.app')
@include('__partial.select2')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Show User</h3>
                <div class="card-tools">
                    <a href="{{ url('/admin/users') }}" class="btn btn-sm btn-pill btn-default"><i class="fas fa-arrow-left mr-2"></i> Back to Table</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Photo</th>
                            <td><img src="{{ $user->photo }}" alt="photo-user" width="100px"></td>
                        </tr>
                        <tr>
                            <th scope="row">ID</th>
                            <td>{{ $user->id }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Username</th>
                            <td>{{ $user->username }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Name</th>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Email</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Address</th>
                            <td>{{ $user->address }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Email verified at</th>
                            <td>{{ $user->email_verified_at }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Remember Token</th>
                            <td>{{ $user->remember_token }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Role</th>
                            <td>{{ ucfirst($user->role) }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Created at</th>
                            <td>{{ $user->created_at }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Update at</th>
                            <td>{{ $user->updated_at }}</td>
                        </tr>
                    </tbody>
                </table>
                <div class="float-right">
                    <a href="/admin/users/edit/{{ $user->id }}"><button type="button" class="btn btn-primary"><i class="fas fa-pen-fill"></i> Edit</button></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
