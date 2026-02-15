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
                {{-- @foreach ($items as $item) --}}
                {{-- @if ($items->id == $id) --}}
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
                        <td><img src="{{ $items->photo }}" width="150px" alt=""></td>
                        </tr>
                        <tr>
                        <th scope="row">ID</th>
                        <td>{{ $items->id }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Name</th>
                        <td>{{ $items->name }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Description</th>
                        <td>{{ $items->description }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Category</th>
                        <td>{{ $items->category->title }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Rating</th>
                        <td>{{ $items->rating }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Review</th>
                        <td>{{ $items->reviewer ?? "-" }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Stock</th>
                        <td>{{ $items->stock }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Price</th>
                        <td>Rp</span>{{ number_format($items->price,2, ',', '.') }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Sold</th>
                        <td>{{ $items->sold }}</td>
                        </tr>
                        @if($items->variants && $items->variants->count() > 0)
                        <tr>
                        <th scope="row">Ukuran & Harga</th>
                        <td>
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Ukuran</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items->variants as $variant)
                                    <tr>
                                        <td>{{ $variant->name }}</td>
                                        <td>Rp{{ number_format($variant->price,2, ',', '.') }}</td>
                                        <td>{{ $variant->stock }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </td>
                        </tr>
                        @endif
                        <tr>
                        <th scope="row">Created at</th>
                        <td>{{ $items->created_at }}</td>
                        </tr>
                        <tr>
                        <th scope="row">Update at</th>
                        <td>{{ $items->updated_at }}</td>
                        </tr>
                    </tbody>
                    </table>
                    <div class="float-end">
                    <a href="/admin/products/edit/{{ $items->id }}"><button type="button" class="btn btn-primary"><i class="fas fa-pen-fill"></i> Edit</button></a>
                    </div>
                    {{-- @endif --}}
                {{-- @endforeach --}}
            </div>
        </div>
    </div>
</div>
@endsection
