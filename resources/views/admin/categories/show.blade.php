@extends('admin.layouts.app')
@include('__partial.select2')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Show Category</h3>
                <div class="card-tools">
                    <a href="{{ url('/admin/categories') }}" class="btn btn-sm btn-pill btn-default"><i class="fas fa-arrow-left mr-2"></i> Back to Table</a>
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
                            <td><img src="{{ $data->photo_url }}" alt="photo-user" width="100px"></td>
                        </tr>
                        <tr>
                            <th scope="row">Title</th>
                            <td>{{ $data->title }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Created at</th>
                            <td>{{ $data->created_at }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Last Updated</th>
                            <td>{{ $data->updated_at }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Creator</th>
                            <td>{{ $data->creator->name }}</td>
                        </tr>
                    </tbody>
                </table>
                <div class="float-right">
                    <a href="/admin/categories/edit/{{ $data->id }}"><button type="button" class="btn btn-primary"><i class="fas fa-pen-fill"></i> Edit</button></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
