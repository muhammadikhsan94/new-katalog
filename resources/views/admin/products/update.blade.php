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
                        <div class="col" id="stockField">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" class="form-control" id="stock" value="{{ $item->stock }}" name="stock" placeholder="Stock">
                        </div>
                        <div class="col" id="priceField">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control" id="price" name="price" value="{{ $item->price }}" placeholder="Price">
                        </div>
                        <div class="col">
                            <label for="discount_koperasi" class="form-label">Discount Member Koperasi<sup class="text-danger">*</sup></label>
                            <input type="number" class="form-control" id="discount_koperasi" name="discount_koperasi" placeholder="Discount" value="{{ $item->discount_koperasi }}" required>
                        </div>
                    </div>

                    <!-- Variant / Ukuran Section -->
                    <div class="form-group mt-3">
                        <label class="form-label">Ukuran & Harga <small class="text-muted">(Opsional - kosongkan jika produk tidak memiliki ukuran)</small></label>
                        <table class="table table-bordered" id="variantTable">
                            <thead class="bg-light">
                                <tr>
                                    <th width="30%">Nama Ukuran</th>
                                    <th width="30%">Harga</th>
                                    <th width="25%">Stok</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="variantBody">
                                @if($item->variants && $item->variants->count() > 0)
                                    @foreach($item->variants as $index => $variant)
                                    <tr>
                                        <td>
                                            <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                                            <input type="text" class="form-control" name="variants[{{ $index }}][name]" value="{{ $variant->name }}" placeholder="Contoh: S, M, L, XL" required>
                                        </td>
                                        <td><input type="number" class="form-control" name="variants[{{ $index }}][price]" value="{{ $variant->price }}" placeholder="Harga" required></td>
                                        <td><input type="number" class="form-control" name="variants[{{ $index }}][stock]" value="{{ $variant->stock }}" placeholder="Stok" required></td>
                                        <td><button type="button" class="btn btn-sm btn-danger removeVariant"><i class="fas fa-trash"></i></button></td>
                                    </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-sm btn-info" id="addVariant"><i class="fas fa-plus mr-1"></i> Tambah Ukuran</button>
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
</div>

<script>
    var variantIndex = {{ $item->variants ? $item->variants->count() : 0 }};

    document.getElementById('addVariant').addEventListener('click', function() {
        var tbody = document.getElementById('variantBody');
        var row = document.createElement('tr');
        row.innerHTML = `
            <td><input type="text" class="form-control" name="variants[${variantIndex}][name]" placeholder="Contoh: S, M, L, XL" required></td>
            <td><input type="number" class="form-control" name="variants[${variantIndex}][price]" placeholder="Harga" value="0" required></td>
            <td><input type="number" class="form-control" name="variants[${variantIndex}][stock]" placeholder="Stok" value="0" required></td>
            <td><button type="button" class="btn btn-sm btn-danger removeVariant"><i class="fas fa-trash"></i></button></td>
        `;
        tbody.appendChild(row);
        variantIndex++;
        toggleMainFields();
    });

    document.getElementById('variantBody').addEventListener('click', function(e) {
        if (e.target.closest('.removeVariant')) {
            e.target.closest('tr').remove();
            toggleMainFields();
        }
    });

    function toggleMainFields() {
        var hasVariants = document.getElementById('variantBody').children.length > 0;
        var stockField = document.getElementById('stockField');
        var priceField = document.getElementById('priceField');
        if (hasVariants) {
            stockField.style.display = 'none';
            priceField.style.display = 'none';
            document.getElementById('stock').value = 0;
            document.getElementById('price').value = 0;
        } else {
            stockField.style.display = '';
            priceField.style.display = '';
        }
    }

    // Run on page load
    toggleMainFields();
</script>
@endsection
