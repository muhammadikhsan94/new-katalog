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
                <form action="/admin/products/store" method="post" enctype="multipart/form-data" onsubmit="createAlert()">
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="photo" class="form-label">Product Photo<sup class="text-danger">*</sup></label>
                        <input type="file" class="form-control" id="photo" name="photos" placeholder="Product photo" required>
                    </div>
                    <div class="form-group">
                        <label for="name" class="form-label">Product Name<sup class="text-danger">*</sup></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Product name" required>
                    </div>
                    <div class="row form-group">
                        <div class="col">
                            <label for="category" class="form-label">Category<sup class="text-danger">*</sup></label>
                            <select id="category" class="form-control select2" name="category_id" aria-label="Default select example" required>
                                <option value="" selected disabled>Choose</option>
                                @foreach ($category as $item)
                                    <option value="{{ $item->id }}">{{ $item->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label for="name" class="form-label">Stock<sup class="text-danger">*</sup></label>
                            <input type="number" class="form-control" id="stock" name="stock" placeholder="Stock" value="0" required>
                        </div>
                        <div class="col">
                            <label for="name" class="form-label">Price<sup class="text-danger">*</sup></label>
                            <input type="number" class="form-control" id="price" name="price" placeholder="Price" value="0" required>
                        </div>
                        <div class="col">
                            <label for="name" class="form-label">Discount Member Koperasi<sup class="text-danger">*</sup></label>
                            <input type="number" class="form-control" id="discount_koperasi" name="discount_koperasi" placeholder="Discount" value="0" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description" class="form-label">Description<sup class="text-danger">*</sup></label>
                        <textarea class="form-control" id="description" name="description" placeholder="Description" rows="3" required></textarea>
                    </div>

                    <button id='btn-submit' type="submit" class="btn btn-success float-right"><i class="fas fa-save mr-2"></i>Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
