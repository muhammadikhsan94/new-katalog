@extends('admin.layouts.app')
@include('__partial.select2')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Create Product</h3>
                <div class="card-tools">
                    <a href="{{ url('/admin/products') }}" class="btn btn-sm btn-pill btn-default"><i class="fas fa-arrow-left mr-2"></i> Back to Table</a>
                </div>
            </div>
            <div class="card-body">
                @foreach ($items as $item)
                @if ($item->id == $id)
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
                        <td><img src="{{ $item->photo }}" width="150px" alt=""></td>
                        </tr>
                        <tr>
                        <th scope="row">ID</th>
                        <td>{{ $item->id }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Name</th>
                        <td>{{ $item->name }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Description</th>
                        <td>{{ $item->description }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Category</th>
                        <td>{{ $item->category->title }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Rating</th>
                        <td>{{ $item->rating }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Review</th>
                        <td>{{ $item->reviewer ?? "-" }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Stock</th>
                        <td>{{ $item->stock }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Price</th>
                        <td>Rp</span>{{ number_format($item->price,2, ',', '.') }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Sold</th>
                        <td>{{ $item->sold }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Created at</th>
                        <td>{{ $item->created_at }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Update at</th>
                        <td>{{ $item->updated_at }}</td>
                        </tr>
                    </tbody>
                    </table>
                    <div class="float-end">
                    <a href="/admin/products/edit/{{ $item->id }}"><button type="button" class="btn btn-primary"><i class="fas fa-pen-fill"></i> Edit</button></a>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
