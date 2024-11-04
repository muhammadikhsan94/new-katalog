@extends('user.layout')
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
                            <tr>
                                <td class="align-middle"><img src="{{ $cart->item->photo }}" alt="" style="width: 50px;">
                                    <a href="/products/show/{{ $cart->item_id }}" class="text-decoration-none text-secondary">{{ mb_strimwidth($cart->item->name, 0, 30, "...") }}</a>
                                </td>
                                <td class="align-middle">Rp{{ number_format($cart->item->price,2, ',', '.') }}</td>
                                <td class="align-middle m-auto">
                                    <div class="d-flex align-items-center justify-content-center">
                                    <form action="/carts/update" method="post">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="item_id" value="{{ $cart->item_id }}">
                                        <div class="input-group quantity" style="width: 130px;">
                                            <div class="input-group-btn">
                                                <button type="submit" value='-1' name="minus" class="btn btn-warning rounded-0 btn-minus">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </div>
                                            <input type="number" name="quantity" class="form-control bg-light border-0 text-center" value="{{ $cart->quantity > $cart->item->stock ? $cart->item->stock : $cart->quantity }}">
                                            <div class="input-group-btn">
                                                <button type="submit" value='1' class="btn btn-warning rounded-0 btn-plus" name="plus">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                                <td class="align-middle">Rp{{ number_format($cart->item->price * $cart->quantity,2, ',', '.') }}</td>
                                <td class="align-middle"><a class="btn btn-sm btn-danger rounded-0" href="/carts/delete?item_id={{$cart->item_id}}"><i class="fa fa-times"></i></a></td>
                            </tr>
                           @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-4">
                    <form class="mb-5" action="">
                        <div class="input-group">
                            <input type="text" class="form-control border-0 rounded-0" placeholder="Coupon Code">
                            <div class="input-group-append">
                                <button class="btn btn-warning rounded-0">Apply Coupon</button>
                            </div>
                        </div>
                    </form>
                    <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-light pe-3">Cart Summary</span></h5>
                    <div class="bg-light p-30 mb-5">
                        <div class="border-bottom pb-2">
                            <div class="d-flex justify-content-between mb-3">
                                <h6>Subtotal</h6>
                                <h6>Rp{{ number_format($subtotal,2, ',', '.') }}</h6>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h6 class="font-weight-medium">Shipping</h6>
                                <h6>Rp{{ number_format(0,2, ',', '.') }}</h6>
                            </div>
                        </div>
                        <div class="pt-2">
                            <div class="d-flex justify-content-between mt-2">
                                <h5>Total</h5>
                                <h5>Rp{{ number_format($subtotal + 0,2, ',', '.') }}</h5>
                            </div>
                            <form action="/carts/checkout" method="post">
                                {{-- onsubmit="{{ !auth()->check() ? 'return authAlert(this);' : ($subtotal ? 'return cartAlert(this);' : 'return alert("tidak ada data!")') }}" --}}
                            {{ csrf_field() }}
                                <button class="btn btn-block btn-warning rounded-0 font-weight-bold my-3 py-3">Proceed To Checkout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Back to Top -->
        <a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>
        </main>
      </div>
    </div>
@endsection
