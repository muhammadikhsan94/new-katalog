@extends('user.layout')
@section('content.user')
    <div class="container mt-5">
        @if (session('error'))
            <div class="alert alert-icon alert-danger alert-dismissible" role="alert">
                <i class="fas fa-info me-2" aria-hidden="true"></i>
                {{ session('error') }}
            </div>
        @endif

        <h4>Orders</h4>
        <div class="row">
            <div class="col">
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <tbody class="align-middle">
                            <tr>
                                <th>Invoice</th>
                                <td>{{ $orders->invoice }}</td>
                            </tr>
                            <tr>
                                <th>Date Transaction</th>
                                <td>{{ TglWaktuIndonesia($orders->created_at) }}</td>
                            </tr>
                            <tr>
                                <th>Subtotal</th>
                                <th>{{ number_to_currency($orders->subtotal, 2) }}</th>
                            </tr>
                            <tr>
                                <th>Discount</th>
                                <th class="text-{{ $orders->discount > 0 ? 'danger' : 'dark' }}">{{ number_to_currency($orders->discount, 2) }}</th>
                            </tr>
                            <tr>
                                <th>Total</th>
                                <th>{{ number_to_currency($orders->total, 2) }}</th>
                            </tr>
                            <tr>
                                <th>Payment</th>
                                <td>{{ strtoupper($orders->pembayaran) }}</td>
                            </tr>
                            @if($orders->pembayaran != 'cash' && !is_null($orders->payment_photo))
                            <tr>
                                <th>Payment Photo</th>
                                <td><a href="{{ $orders->payment_photo }}" class="btn text-primary" target=new>BUKTI TRANSFER</a></td>
                            </tr>
                            @endif
                            <tr>
                                <th>Shipping</th>
                                <td>{{ strtoupper($orders->pengiriman) }}</td>
                            </tr>
                            @if($orders->pengiriman == 'kirim ke rumah')
                            <tr>
                                <th>Shipping Address</th>
                                <td>{{ auth()->user()->address }}</td>
                            </tr>
                            @endif
                            @if($orders->pengiriman == 'kirim ke unit')
                            <tr>
                                <th>Shipping Address</th>
                                <td>{{ auth()->user()->unit->name ?? "-" }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th>Phone</th>
                                <td>{{ auth()->user()->phone ?? "-" }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                @if ($orders->status == 4)
                                    <td class="fst-italic text-success">Pesanan Selesai</td>
                                @elseif (($orders->status == 1) )
                                    @if(is_null($orders->payment_photo))
                                    <td class="fst-italic text-warning">Menunggu Pembayaran</td>
                                    @else
                                    <td class="fst-italic text-warning">Menunggu Validasi Pembayaran</td>
                                    @endif
                                @elseif (($orders->status == 2) )
                                    <td class="fst-italic text-primary">Pesanan Sedang Dikemas</td>
                                @elseif (($orders->status == 3) )
                                    <td class="text-info fst-italic">Pesanan Dalam Proses Pengiriman</td>
                                @elseif (($orders->status == 0) )
                                    <td class="text-muted fst-italic">Menunggu Verifikasi</td>
                                @else
                                    <td class="text-danger fst-italic">Pesanan Dibatalkan</td>
                                @endif
                            </tr>
                            <tr>
                                <th>Updater Name</th>
                                <td>{{ $orders->updater->name ?? "-" }}</td>
                            </tr>
                            <tr>
                                <th>Updater Date</th>
                                <td>{{ TglWaktuIndonesia($orders->updated_at) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @if($orders->status == 1 && is_null($orders->payment_photo))
            <div class="col">
                <form action="{{ route('order.cust.payment', $orders->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if($orders->pembayaran == 'qris')
                    <div class="mb-3">
                        <label class="form-label me-5">Scan QrCode</label>
                        <img src="{{ asset('images/qris.jpg') }}" class="img-responsive" style="height: 400px" />
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Payment Photo</label>
                        <input type="file" class="form-control" name="payment_photo" accept="image/png, image/gif, image/jpeg" required>
                    </div>
                    <div class="modal-bottom">
                        <button class="btn btn-primary" type="submit" onclick="return confirm('Apakah foto bukti transfer sudah sesuai ?')">Upload</button>
                    </div>
                </form>
            </div>
            @endif
        </div>

        <h4 class="mt-4">Items Order</h4>
        <div class="row">
            <div class="col">
                <div class="table-responsive">
                    <table class="table table-striped table-sm" style="table-layout: fixed;">
                        <thead>
                            <tr>
                                <th width="5%">Photo</th>
                                <th>Product</th>
                                <th>Ukuran</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Quantity</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr class="align-middle">
                                    <td width="5%"><img src="{{ $item->item->photo }}" class="img-fluid"></td>
                                    <td><a href="/products/show/{{$item->item_id}}">{{ $item->item->name }}</a></td>
                                    <td>{{ $item->ukuran ?? '-' }}</td>
                                    <td class="text-end">{{ number_to_currency($item->harga,2) }}</td>
                                    <td class="text-end">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_to_currency(($item->harga * $item->quantity),2) }}</td>
                                </tr>
                            @empty
                                <tr class="align-middle">
                                    <th colspan="6" class="text-center">Empty Data</th>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($items->count() > 0)
                        <tfoot>
                            <tr>
                                <th colspan="4">TOTAL</th>
                                <th class="text-end">{{ array_sum(array_column($items->toArray(), 'quantity')) }}</th>
                                <th class="text-end">{{ number_to_currency( $totals, 2 ) }}</th>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        @if($orders->status == 4)
        <div class="row">
            @if($review->count() == 0)
            <div class="col">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-success" id="btnAddReview">Add Review</button>
                </div>
            </div>
            @endif
            <div id="addReview" class="my-4">
                <form action="{{ route('review.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $orders->id }}">
                    <div class="table-responsive">
                        <table class="table table-striped table-sm" style="table-layout: fixed;">
                            <thead>
                                <tr>
                                    <th width="5%">Photo</th>
                                    <th>Product</th>
                                    <th>Rating<sup class="text-danger">*</sup></th>
                                    <th>Review<sup class="text-danger">*</sup></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $no=>$item)
                                    <tr class="align-middle">
                                        <td width="5%"><img src="{{ $item->item->photo }}" class="img-fluid"></td>
                                        <td>{{ $item->item->name }}</td>
                                        <td>
                                            <input type="hidden" name="item_id[]" value="{{ $item->item_id }}">
                                            <div class="d-flex justify-content-between">
                                                @for ($i=1;$i<=5;$i++)
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input star" type="radio" name="rating[{{$no}}]" value="{{ $i }}">
                                                    <label class="form-check-label" for="inlineCheckbox1">{{ $i }}</label>
                                                </div>
                                                @endfor
                                            </div>
                                        </td>
                                        <td>
                                            <textarea class="form-control review" name="review[]"></textarea>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="input-group">
                                <label class="input-group-text" for="inputGroupFile01">Review Photo</label>
                                <input class="form-control photo_url" type="file" name="photo_url" accept="image/png, image/gif, image/jpeg">
                            </div>
                        </div>
                        <div class="col">
                            <button class="btn btn-primary col-12" type="submit" onclick="return confirm('Simpan hasil ulasan pesanan anda ?')">Review</button>
                        </div>
                    </div>
                </form>
            </div>
            @if($review->count() > 0)
            <h4 class="mt-4">Reviews</h4>
            <div class="col">
                <div class="table-responsive">
                    <table class="table table-striped table-sm" style="table-layout: fixed;">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Rating</th>
                                <th>Review</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($review as $value)
                                <tr class="align-middle">
                                    <td>{{ $value->item->name }}</td>
                                    <td class="text-center">
                                        @for ($i=1;$i<=5;$i++)
                                            @if($i<=$value->rating)
                                            <i class="fa fa-star me-1" style="color: orange;"></i>
                                            @else
                                            <i class="far fa-star me-1"></i>
                                            @endif
                                        @endfor
                                    </td>
                                    <td>{!! $value->review !!}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
        @endif
    </div>
@endsection

@push('js')
<script>
    //Javascript:
    function postToController() {
        for (i = 0; i < document.getElementsByName('rating').length; i++) {
                if(document.getElementsByName('rating')[i].checked == true) {
                    var ratingValue = document.getElementsByName('rating')[i].value;
                    break;
                }
        }
        alert(ratingValue);
    }

    $(document).ready(function() {
        $('#addReview').hide();
        $('#btnAddReview').click(function() {
            $('#addReview').show();
            $('.star').prop('required', true);
            $('.review').prop('required', true);
            $('.photo_url').prop('required', false);
        });
    });
</script>
@endpush
