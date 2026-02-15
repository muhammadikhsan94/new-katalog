@extends('layouts.global')
@section('content_home')
    <!-- Shop Detail Start -->
    <div class="container pb-4 mt-lg-4">
        <div class="row">
            @if (session('error'))
                <div class="alert alert-icon alert-danger alert-dismissible" role="alert">
                    <i class="fas fa-info me-2" aria-hidden="true"></i>
                    {{ session('error') }}
                </div>
            @endif
            <div class="col-lg-5 mb-30">
                <div class="swiper mySwiper placeholder-glow bg-white">
                    <div class="swiper-wrapper" role="button">
                        <div class="swiper-slide m-auto">
                            <img class="w-100 h-100" src="{{ $item->photo }}" alt="Image">
                        </div>
                        <div class="swiper-slide m-auto">
                            <img class="w-100 h-100" src="{{ $item->photo }}" alt="Image">
                        </div>
                        <div class="swiper-slide m-auto">
                            <img class="w-100 h-100" src="{{ $item->photo }}" alt="Image">
                        </div>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>

            <div class="col-lg-7 h-auto">
                <div class="h-100 bg-white p-4">
                    <h3>{{ $item->name }}</h3>
                    <div class="d-flex align-items-center mb-3">
                        <small class="fa fa-star text-warning me-1"></small>
                        <small class="me-1">{{ $item->rating }}</small>
                        <small>({{ $item->sold }})</small>
                    </div>

                    @if($variants->count() > 0)
                        {{-- Harga ditampilkan berdasarkan variant yang dipilih --}}
                        <h3 class="font-weight-semi-bold mb-2" id="displayPrice">
                            Rp{{ number_format((auth()->check() && auth()->user()->a_koperasi == 1 ? $variants->first()->price - $item->discount_koperasi : $variants->first()->price),2, ',', '.') }}
                        </h3>
                        <p class="mb-2" id="displayStock">Stock: {{ $variants->first()->stock }} Pcs</p>

                        {{-- Pilihan Ukuran --}}
                        <div class="mb-3">
                            <strong class="me-2">Ukuran:</strong>
                            <div class="d-inline-flex flex-wrap gap-2 mt-1">
                                @foreach($variants as $index => $variant)
                                    <button type="button"
                                        class="btn btn-sm rounded-pill variant-btn {{ $index == 0 ? 'btn-warning' : 'btn-outline-warning' }}"
                                        data-variant-id="{{ $variant->id }}"
                                        data-variant-price="{{ $variant->price }}"
                                        data-variant-stock="{{ $variant->stock }}"
                                        data-variant-name="{{ $variant->name }}"
                                        data-discount="{{ $item->discount_koperasi }}"
                                        onclick="selectVariant(this)">
                                        {{ $variant->name }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <h3 class="font-weight-semi-bold mb-4">Rp{{ number_format((auth()->check() && auth()->user()->a_koperasi == 1 ? $item->price - $item->discount_koperasi : $item->price),2, ',', '.') }}</h3>
                        <p class="mb-4">Stock: {{ $item->stock }} Pcs</p>
                    @endif

                    <div class="container-fluid">
                        <div class="row">
                            <div class="col">
                                <form class="" action="/carts/add" method="POST" onsubmit="{{ auth()->check() ? '' : 'return authAlert(this);'}}">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="user_id" value="{{ Auth::user()->id ?? null }}">
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    @if($variants->count() > 0)
                                        <input type="hidden" name="item_variant_id" id="selectedVariantId" value="{{ $variants->first()->id }}">
                                    @endif
                                    <div class="d-flex align-items-center mb-4 pt-2">
                                        <div class="input-group quantity mr-3" style="width: 130px;">
                                            <div class="input-group-btn">
                                                <button class="btn btn-warning rounded-0 btn-minus" type="button" onclick="let current = $('#quantity').val(); if(current>1) { $('#quantity').val(parseInt(current)-1); }">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </div>
                                            <input type="text" class="form-control bg-light border-0 text-center" id="quantity" name="quantity" value="1" min="1" max="{{ $variants->count() > 0 ? $variants->first()->stock : $item->stock }}" required>
                                            <div class="input-group-btn">
                                                <button class="btn btn-warning rounded-0 btn-plus" type="button" onclick="let current = $('#quantity').val(); $('#quantity').val(parseInt(current)+1);">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-warning ms-3 px-3 rounded-0"><i class="fa fa-shopping-cart mr-1"></i> Add To Cart</button>
                                    </div>
                                </form>
                            </div>
                            <div class="col">
                                <form class="pt-2" action="/wishlists/add" method="POST" onsubmit="{{ auth()->check() ? 'return wishlistAlertSuccess(this);' : 'return wishlistAlertFailed(this);'}}">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="user_id" value="{{ Auth::user()->id ?? null }}">
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">

                                    <button type="submit" class="btn btn-warning ms-3 px-3 rounded-0"><i class="fa fa-heart mr-1"> Add To Wishlist</i></button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex pt-2">
                        <strong class="text-dark me-2">Share on:</strong>
                        <div class="d-inline-flex">
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-pinterest"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-lg-4">
            <div class="col">
                <div class="bg-white p-xl-5">
                      <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                          <button class="nav-link text-dark active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Description</button>
                          <button class="nav-link text-dark" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Information</button>
                        </div>
                      </nav>
                      <div class="tab-content" id="nav-tabContent">
                        <div class="tab-pane fade show active py-4 px-2" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab" tabindex="0">
                            <h4 class="mb-3">Product Description</h4>
                            <p>{{ $item->description }}</p>
                        </div>
                        <div class="tab-pane fade py-4 px-2" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab" tabindex="0">
                            <h4 class="mb-3">Additional Information</h4>
                            @if($variants->count() > 0)
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Ukuran</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($variants as $variant)
                                    <tr>
                                        <td>{{ $variant->name }}</td>
                                        <td>Rp{{ number_format($variant->price, 2, ',', '.') }}</td>
                                        <td>{{ $variant->stock }} Pcs</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else
                            <p>Eos no lorem eirmod diam diam, eos elitr et gubergren diam sea. Consetetur vero aliquyam invidunt duo dolores et duo sit. Vero diam ea vero et dolore rebum, dolor rebum eirmod consetetur invidunt sed sed et, lorem duo et eos elitr, sadipscing kasd ipsum rebum diam.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-lg-4">
            <div class="col">
                <div class="bg-white p-xl-5">
                    <h2 class="text-uppercase fs-5 text-secondary">Reviews</h2>
                    <hr width="70px">
                    <h6 class="mb-4">{{ $item->reviewer }} review for {{ $item->name }}</h6>
                    @forelse ($reviews as $review)
                    <hr class="text-muted">
                        <div class="media">
                            <img src="/storage/images/person-dummy.jpg" alt="Image" class="img-fluid mr-3 mt-1" style="width: 45px;">
                            <div class="media-body">
                                <h6>{{ $review->user->name }}<small> - <i>{{ $review->created_at }}</i></small></h6>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <p>{!! $review->review !!}</p>
                            </div>
                        </div>
                    @empty
                    <div class="media">
                        <h4 class="text-muted">TIDAK ADA REVIEW</h4>
                    </div>
                    @endforelse
                    {{ $reviews->links() }}
                </div>
            </div>
        </div>
    </div>
    <!-- Shop Detail End -->


    <!-- Products Start -->
    <div class="container">
        <div class="bg-white p-xl-5">
            <h2 class="text-uppercase fs-5 text-secondary">Related Product</h2>
            <hr width="70px">
            <div class="row">
                @foreach ($related as $item)
                    <div class="col-md-2 col-6 mt-3 mx-0" aria-hidden="true">
                        <div class="card border-1 border-light shadow-sm position-relative" role="button" onclick="redirectTo('/products/show/{{ $item->id }}')">
                            <img src="{{ $item->photo }}" height="200px" class="card-img-top placeholder" alt="...">
                            <div class="card-body p-2 placeholder-wave">
                                <span class="placeholder">{{ mb_strimwidth($item->name, 0, 56, "...") }}</span>
                                <div class="d-flex align-items-center">
                                    <small class="fa fa-star text-warning me-1"></small>
                                    <small class="me-1">{{ $item->rating }}</small>
                                    <small>({{ $item->sold }})</small>
                                </div>
                                <p class="card-price mb-1 placeholder placeholder-lg w-75">
                                    <span class="">Rp</span>
                                    {{ number_format($item->price, 2, ',', '.') }}
                                </p>
                                <p class="text-secondary card-sold placeholder placeholder-xs w-75 ">
                                    @if ($item->sold > 20000)20.000+
                                    @elseif ($item->sold > 10000)10.000+
                                    @elseif ($item->sold > 5000)5.000+
                                    @elseif ($item->sold > 2000)2.000+
                                    @elseif ($item->sold > 1000)1.000+
                                    @else {{ $item->sold }}
                                    @endif
                                    Total Terjual
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Products End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-warning back-to-top rounded-0 "><i class="fa fa-angle-double-up"></i></a>

    @if($variants->count() > 0)
    <script>
        var isKoperasi = {{ auth()->check() && auth()->user()->a_koperasi == 1 ? 'true' : 'false' }};

        function selectVariant(btn) {
            // Update tombol aktif
            document.querySelectorAll('.variant-btn').forEach(function(b) {
                b.classList.remove('btn-warning');
                b.classList.add('btn-outline-warning');
            });
            btn.classList.remove('btn-outline-warning');
            btn.classList.add('btn-warning');

            var price = parseInt(btn.dataset.variantPrice);
            var stock = parseInt(btn.dataset.variantStock);
            var discount = parseInt(btn.dataset.discount) || 0;
            var variantId = btn.dataset.variantId;

            // Update harga
            var displayPrice = isKoperasi ? price - discount : price;
            document.getElementById('displayPrice').textContent = 'Rp' + numberFormat(displayPrice);

            // Update stok
            document.getElementById('displayStock').textContent = 'Stock: ' + stock + ' Pcs';

            // Update hidden input variant id
            document.getElementById('selectedVariantId').value = variantId;

            // Update max quantity
            document.getElementById('quantity').setAttribute('max', stock);
            document.getElementById('quantity').value = 1;
        }

        function numberFormat(num) {
            return num.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
    </script>
    @endif
@endsection
