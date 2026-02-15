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
                        <div class="col" id="stockField">
                            <label for="stock" class="form-label">Stock<sup class="text-danger">*</sup></label>
                            <input type="number" class="form-control" id="stock" name="stock" placeholder="Stock" value="0">
                        </div>
                        <div class="col" id="priceField">
                            <label for="price" class="form-label">Price<sup class="text-danger">*</sup></label>
                            <input type="number" class="form-control" id="price" name="price" placeholder="Price" value="0">
                        </div>
                        <div class="col">
                            <label for="discount_koperasi" class="form-label">Discount Member Koperasi<sup class="text-danger">*</sup></label>
                            <input type="number" class="form-control" id="discount_koperasi" name="discount_koperasi" placeholder="Discount" value="0" required>
                        </div>
                    </div>

                    <!-- Variant / Ukuran Section -->
                    <div class="form-group">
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
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-sm btn-info" id="addVariant"><i class="fas fa-plus mr-1"></i> Tambah Ukuran</button>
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

<script>
    var variantIndex = 0;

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
</script>
@endsection
