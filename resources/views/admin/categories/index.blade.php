@extends('admin.layouts.app')
@include('__partial.datatable')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Categories</h3>
                <div class="card-tools">
                    <a href="{{ url('/admin/categories/create') }}" class="btn btn-sm btn-pill btn-primary"><i class="fas fa-plus mr-2"></i> Create Category</a>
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
                                <th scope="col">Title</th>
                                <th scope="col">Created at</th>
                                <th scope="col">Last Updated</th>
                                <th scope="col">Creator</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                                <tr>
                                    @if(!is_null($item->photo_url))
                                    <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")><img src="{{ $item->photo_url }}" width="50px" class="rounded-circle img-thumbnail" alt="photo-user"></td>
                                    @else
                                    <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")>-</td>
                                    @endif
                                    <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")>{{ $item->title }}</td>
                                    <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")>{{ $item->created_at }}</td>
                                    <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")>{{ $item->updated_at }}</td>
                                    <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")>{{ $item->creator->name ?? "-" }}</td>
                                    <td class="py-2 front">
                                        <div class="btn-group" role="group">
                                            <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                              Action
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                                <a class="dropdown-item" href="/admin/categories/show/{{ $item->id }}"><i class="fas fa-eye mr-2"></i> Detail</a>
                                                <a class="dropdown-item" href="/admin/categories/edit/{{ $item->id }}"><i class="fas fa-pen mr-2"></i> Edit</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item text-danger" href="/admin/categories/delete/{{ $item->id }}" onclick="return confirm('Apakah anda yakin ingin menghapus kategori berikut ?')"><i class="fas fa-trash-alt mr-2"></i> Delete</a>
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
