@extends('admin.layouts.app')
@include('__partial.datatable')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Products</h3>
                <div class="card-tools">
                    <a href="{{ url('/admin/products/create') }}" class="btn btn-sm btn-pill btn-primary"><i class="fas fa-plus mr-2"></i> Create Product</a>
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
                                <th scope="col">Name</th>
                                <th scope="col">Category</th>
                                <th scope="col">Rating</th>
                                <th scope="col">Review</th>
                                <th scope="col">Stock</th>
                                <th scope="col">Price</th>
                                <th scope="col">Sold</th>
                                <th scope="col">Last Updated</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td class="py-2"><img class="rounded" src="{{ $item->photo }}" width="50px" alt=""></td>
                                    <td class="py-2">{{ mb_strimwidth($item->name, 0, 30, "...") }}</td>
                                    <td class="py-2">{{ $item->category->title ?? "-" }}</td>
                                    <td class="py-2">{{ $item->rating }}</td>
                                    <td class="py-2">{{ $item->reviewer ?? 0 }}</td>
                                    <td class="py-2">{{ array_sum($item->variants->pluck('stock')->toArray()) ?? 0 }}</td>
                                    <!-- rentang harga -->
                                    <td class="py-2">{{ $item->variants->count() > 1 ? number_without_currency($item->variants->min('price') ?? 0, 0) . " s/d " . number_without_currency($item->variants->max('price') ?? 0, 0) : number_without_currency($item->variants->first()->price ?? 0, 0) }}</td>
                                    <td class="py-2">{{ $item->sold }}</td>
                                    <td class="py-2">{{ $item->updated_at }}</td>
                                    <td class="py-2 front">
                                        <div class="btn-group" role="group">
                                            <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                              Action
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                                <a class="dropdown-item" href="/admin/products/show/{{ $item->id }}"><i class="fas fa-eye mr-2"></i> Detail</a>
                                                <a class="dropdown-item" href="/admin/products/edit/{{ $item->id }}"><i class="fas fa-pen mr-2"></i> Edit</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item text-danger" href="/admin/products/delete/{{ $item->id }}" onclick="return confirm('Apakah anda yakin ingin menghapus produk berikut ?')"><i class="fas fa-trash-alt mr-2"></i> Delete</a>
                                            </div>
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
