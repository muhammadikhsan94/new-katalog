@extends('admin.layouts.app')
@include('__partial.select2')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Update Category</h3>
                <div class="card-tools">
                    <a href="{{ url('/admin/categories') }}" class="btn btn-sm btn-pill btn-default"><i class="fas fa-arrow-left mr-2"></i> Back to Table</a>
                </div>
            </div>
            <div class="card-body">
                <form action="/admin/categories/update" method="post" enctype="multipart/form-data" onsubmit="createAlert()">
                {{ csrf_field() }}
                <input type="hidden" name="id" value="{{ $data->id }}">
                <div class="mb-3">
                    <img src="{{ $data->photo_url }}" alt="photo-user" width="100px">
                    <input type="hidden" class="form-control" id="oldPhoto" value="{{ $data->photo_url }}" name="photo" placeholder="Old Photo">
                </div>

                <div class="mb-3">
                    <label for="newPhoto" class="form-label">Photo</label>
                    <input type="file" class="form-control" id="newPhoto" name="newPhoto" placeholder="New Photo">
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" value="{{ $data->title }}" name="title" placeholder="Title" required>
                </div>

                <button type="submit" class="btn btn-success float-right">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
