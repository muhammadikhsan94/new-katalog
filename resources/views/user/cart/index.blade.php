@extends('user.layout')

@php
    $discount = 0;
@endphp

@section('content.user')
<div class="container">
    <main class="">
        <!-- Breadcrumb Start -->
        <div class="container mt-4">
            <div class="row">
                <div class="col-12">
                    <nav class="breadcrumb bg-white mb-5 py-3 px-3">
                        <a class="breadcrumb-item text-dark" href="#">Home</a>
                        <a class="breadcrumb-item text-dark" href="{{ url('products') }}">Products</a>
                        <span class="breadcrumb-item active">Shopping Cart</span>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Breadcrumb End -->


        <!-- Cart Start -->
        <div class="container-fluid">
            <div class="row px-xl-5">
                @if (session('error'))
                    <div class="alert alert-icon alert-danger alert-dismissible" role="alert">
                        <i class="fas fa-info me-2" aria-hidden="true"></i>
                        {{ session('error') }}
                    </div>
                @endif
                @if (session('success'))
                    <div class="alert alert-icon alert-success alert-dismissible" role="alert">
                        <i class="fas fa-check me-2" aria-hidden="true"></i>
                        {{ session('success') }}
                    </div>
                @endif
                <div class="col-lg-8 table-responsive mb-5">
                    <table class="table table-light table-borderless table-hover text-center mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Products</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Remove</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                           @foreach ($carts as $cart)
                            @php
                                $cartPrice = $cart->variant ? $cart->variant->price : $cart->item->price;
                                $cartStock = $cart->variant ? $cart->variant->stock : $cart->item->stock;
                                $discount = auth()->user()->a_koperasi == 1 ? $discount+($cart->quantity * $cart->item->discount_koperasi) : $discount;
                            @endphp
                            <tr>
                                <td class="align-middle"><img src="{{ $cart->item->photo }}" alt="" style="width: 50px;">
                                    <a href="/products/show/{{ $cart->item_id }}" class="text-decoration-none text-secondary">{{ mb_strimwidth($cart->item->name, 0, 30, "...") }}</a>
                                    @if($cart->variant)
                                        <br><small class="text-muted">Ukuran: {{ $cart->variant->name }}</small>
                                    @endif
                                </td>
                                <td class="align-middle">Rp{{ number_format($cartPrice,2, ',', '.') }}</td>
                                <td class="align-middle m-auto">
                                    <div class="d-flex align-items-center justify-content-center">
                                    <form action="/carts/update" method="post">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="item_id" value="{{ $cart->item_id }}">
                                        <input type="hidden" name="cart_id" value="{{ $cart->id }}">
                                        <input type="hidden" name="item_variant_id" value="{{ $cart->item_variant_id }}">
                                        <div class="input-group quantity" style="width: 130px;">
                                            <div class="input-group-btn">
                                                <button type="submit" value='-1' name="minus" class="btn btn-warning rounded-0 btn-minus">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </div>
                                            <input type="number" name="quantity" class="form-control bg-light border-0 text-center" value="{{ $cart->quantity > $cartStock ? $cartStock : $cart->quantity }}">
                                            <div class="input-group-btn">
                                                <button type="submit" value='1' class="btn btn-warning rounded-0 btn-plus" name="plus">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                                <td class="align-middle">Rp{{ number_format($cartPrice * $cart->quantity,2, ',', '.') }}</td>
                                <td class="align-middle"><a class="btn btn-sm btn-danger rounded-0" href="/carts/delete?cart_id={{$cart->id}}"><i class="fa fa-times"></i></a></td>
                            </tr>
                           @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-4">
                    <form action="/carts/checkout" method="post" onsubmit="{{ !auth()->check() ? 'return authAlert(this);' : ($subtotal ? '' : 'return alert("tidak ada data!")') }}">
                        {{ csrf_field() }}
                        <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-light pe-3">Cart Summary</span></h5>
                        <div class="bg-light p-30 mb-5">
                            <div class="border-bottom pb-2">
                                <div class="d-flex justify-content-between mb-3">
                                    <h6>Subtotal</h6>
                                    <h6>Rp{{ number_format($subtotal,2, ',', '.') }}</h6>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <h6 class="font-weight-medium">Discount</h6>
                                    <h6>Rp{{ number_format($discount,2, ',', '.') }}</h6>
                                </div>
                                <small>Berlaku untuk anggota Koperasi DH Sejahtera</small>
                            </div>
                            <div class="pt-2">
                                <div class="d-flex justify-content-between mt-2">
                                    <h5>Total</h5>
                                    <h5>Rp{{ number_format($subtotal - $discount,2, ',', '.') }}</h5>
                                </div>
                            </div>
                        </div>
                        @if($carts->count() > 0)
                        <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-light pe-3">Pembayaran</span></h5>
                        <div class="bg-light p-30 mb-5">
                            <div class="d-flex justify-content-between">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="pembayaran" value="cash">
                                    <label class="form-check-label" for="inlineCheckbox1">CASH</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="pembayaran" value="qris">
                                    <label class="form-check-label" for="inlineCheckbox1">QRIS</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="pembayaran" value="transfer" id="transfer">
                                    <label class="form-check-label" for="inlineCheckbox1">TRANSFER</label>
                                </div>
                            </div>
                            <div class="mt-4" id="bankTransfer">
                                <div class="d-flex align-items-center">
                                    <h6 class="me-5">Bank</h6>
                                    <select class="form-control" name="bank" id="pilihPembayaran">
                                        <option value="" selected disabled>Pilih Bank</option>
                                        @foreach ($payment as $item)
                                            <option value="{{ $item->id }}">{{ $item->bank . ' - '. $item->no_rekening }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-light pe-3">Pengiriman</span></h5>
                        <div class="bg-light p-30 mb-5">
                            <div class="d-flex justify-content-between align-content-center">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="pengiriman" value="ambil di koperasi">
                                    <label class="form-check-label" for="inlineCheckbox1">Ambil Di Koperasi</label>
                                </div>
                                @if(!is_null(auth()->user()->id_unit))
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="pengiriman" value="kirim ke unit">
                                    <label class="form-check-label" for="inlineCheckbox1">Kirim Ke Unit</label>
                                </div>
                                @endif
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="pengiriman" value="kirim ke rumah">
                                    <label class="form-check-label" for="inlineCheckbox1">Kirim Ke Rumah</label>
                                </div>
                            </div>
                            <div class="mt-4" id="ambilDiKoperasi" style="text-align: justify">
                                <div class="d-flex justify-content-between">
                                    <h6 class="me-5">Alamat Koperasi:</h6>
                                    <h6>Jl. Sutan Jamil No.29, Gedong Meneng, Kec. Rajabasa, Kota Bandar Lampung, Lampung</h6>
                                </div>
                            </div>
                            @if(!is_null(auth()->user()->id_unit))
                            <div class="mt-4" id="kirimKeUnit" style="text-align: justify">
                                <div class="d-flex justify-content-between">
                                    <h6 class="me-5">Kirim ke Unit:</h6>
                                    <h6>{{ auth()->user()->unit->name ?? "-" }}</h6>
                                </div>
                            </div>
                            @endif
                            <div class="mt-4" id="kirimKeRumah" style="text-align: justify">
                                <input type="hidden" id="address" value="{{ auth()->user()->address }}">
                                <div class="d-flex justify-content-between">
                                    <h6 class="me-5">Alamat Rumah:</h6>
                                    <h6>{!! is_null(auth()->user()->address) ? '<span class="text-danger">Update profil dahulu!</span>' : auth()->user()->address !!}</h6>
                                </div>
                            </div>
                        </div>
                        <div class="pt-2">
                            <button id="btnCheckout" class="btn btn-block btn-warning rounded-0 font-weight-bold my-3 py-3" type="submit" onclick="return confirm('Apakah pesanan anda sudah sesuai ?')">Checkout</button>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        <!-- Back to Top -->
        <a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>
        </main>
      </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $('#bankTransfer').hide();
            $('#ambilDiKoperasi').hide();
            $('#kirimKeUnit').hide();
            $('#kirimKeRumah').hide();
            $('#btnCheckout').prop('disabled', true);
            $('input:radio[name="pengiriman"]').prop('disabled', true);
            $('#pilihPembayaran').prop('required', false);

            $('input:radio[name="pembayaran"]').change(function() {
                if ($(this).val() == 'transfer') {
                    $('#bankTransfer').show();
                    $('#pilihPembayaran').prop('required', true);
                } else {
                    $('#bankTransfer').hide();
                    $('#pilihPembayaran').prop('required', false);
                }
                $('input:radio[name="pengiriman"]').prop('disabled', false);
            });

            $('input:radio[name="pengiriman"]').change(function() {
                if ($(this).val() == 'ambil di koperasi') {
                    $('#ambilDiKoperasi').show();
                    $('#kirimKeUnit').hide();
                    $('#kirimKeRumah').hide();
                    $('#btnCheckout').prop('disabled', false);
                } else if ($(this).val() == 'kirim ke unit') {
                    $('#kirimKeUnit').show();
                    $('#ambilDiKoperasi').hide();
                    $('#kirimKeRumah').hide();
                    $('#btnCheckout').prop('disabled', false);
                } else {
                    $('#kirimKeRumah').show();
                    $('#kirimKeUnit').hide();
                    $('#ambilDiKoperasi').hide();

                    if($('#address').val() == "") {
                        $('#btnCheckout').prop('disabled', true);
                    } else {
                        $('#btnCheckout').prop('disabled', false);
                    }
                }
            });
        });
    </script>
@endpush
