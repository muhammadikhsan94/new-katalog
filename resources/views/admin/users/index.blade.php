@extends('admin.layouts.app')
@include('__partial.datatable')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Users</h3>
                <div class="card-tools">
                    <a href="{{ url('/admin/users/create') }}" class="btn btn-sm btn-pill btn-primary"><i class="fas fa-plus mr-2"></i> Create User</a>
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-icon alert-success alert-dismissible" role="alert">
                        <i class="fe fe-check mr-2" aria-hidden="true"></i>
                        <button type="button" class="close" data-dismiss="alert"></button>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="table-data" style="width: 100% !important">
                        <thead>
                            <tr>
                                <th scope="col">Photo</th>
                                <th scope="col">Username</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Role</th>
                                <th scope="col">Last Updated</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td class="py-3"><img src="{{ $user->photo }}" width="50px" class="rounded-circle img-thumbnail" alt="photo-user"></td>
                                    <td class="py-3">{{ $user->username }}</td>
                                    <td class="py-3">{{ $user->name }}</td>
                                    <td class="py-3">{{ $user->email }}</td>
                                    <td class="py-3">{{ ucfirst($user->role)}}</td>
                                    <td class="py-3">{{ $user->updated_at }}</td>
                                    <td class="py-2 front">
                                        <div class="btn-group" role="group">
                                            <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                              Action
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                                <a class="dropdown-item" href="/admin/users/show/{{ $user->id }}"><i class="fas fa-eye mr-2"></i> Detail</a>
                                                <a class="dropdown-item" href="/admin/users/edit/{{ $user->id }}"><i class="fas fa-pen mr-2"></i> Edit</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item text-danger" href="/admin/users/delete/{{ $user->id }}" onclick="return confirm('Apakah anda yakin ingin menghapus kategori berikut ?')"><i class="fas fa-trash-alt mr-2"></i> Delete</a>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
