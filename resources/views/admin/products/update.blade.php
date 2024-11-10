@extends('admin.layouts.app')
@include('__partial.select2')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Update Product</h3>
                <div class="card-tools">
                    <a href="{{ url('/admin/products') }}" class="btn btn-sm btn-pill btn-default"><i class="fas fa-arrow-left mr-2"></i> Back to Table</a>
                </div>
            </div>
            <div class="card-body">
                <form action="/admin/products/update" method="post" enctype="multipart/form-data" onsubmit="createAlert()">
                    {{ csrf_field() }}
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <div class="form-group text-center">
                        <img src="{{ $item->photo }}" width="250" alt="">
                    </div>
                    <div class="form-group">
                        <label for="newPhoto" class="form-label">Product Photo</label>
                        <input type="file" class="form-control" id="newPhoto" value="{{ $item->photo }}" name="newPhoto" placeholder="Product Photo">
                    </div>
                    <div class="form-group">
                        <input type="hidden" class="form-control" id="photo" value="{{ $item->photo }}" name="photo" placeholder="Product photo">
                    </div>
                    <div class="form-group">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="name" value="{{ $item->name }}" name="name" placeholder="Product name">
                    </div>
                    <div class="row">
                        <div class="col">
                            <label for="category" class="form-label">Category<sup class="text-danger">*</sup></label>
                            <select id="category" class="form-select" name="category_id" aria-label="Default select example" required>
                                <option value="" selected disabled>Choose</option>
                                @foreach ($category as $value)
                                    <option value="{{ $value->id }}" {{ $value->id == $item->category_id ? 'selected' : '' }}>{{ $value->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" class="form-control" id="stock" value="{{ $item->stock }}" name="stock" placeholder="Stock">
                        </div>
                        <div class="col">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control" id="price" name="price" value="{{ $item->price }}" placeholder="Price">
                        </div>
                        <div class="col">
                            <label for="name" class="form-label">Discount Member Koperasi<sup class="text-danger">*</sup></label>
                            <input type="number" class="form-control" id="discount_koperasi" name="discount_koperasi" placeholder="Discount" value="{{ $item->discount_koperasi }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" placeholder="Description" rows="3">{{ $item->description }}</textarea>
                    </div>
                    <div class="form-group">
                        <input class="form-control" id="sold" type="hidden" value="{{ $item->created_at }}" placeholder="-" aria-label="Disabled input sold" disabled>
                    </div>
                    <button type="submit" class="btn btn-success float-end">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection
