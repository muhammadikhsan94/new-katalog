@extends('admin.layouts.app')
@include('__partial.datatable')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Orders</h3>
                <div class="card-tools">
                    @if($orders->status == 0)
                    <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.admin.changeStatus', [$orders->id, 'verif']) }}" onclick="return confirm('Apakah anda ingin memverifikasi pesanan berikut ?')" title="Verifikasi" alt="Verifikasi"><i class="fas fa-check fa-lg text-success"></i> </a>
                    <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.admin.changeStatus', [$orders->id, 'failed']) }}" onclick="return confirm('Apakah anda ingin membatalkan pesanan berikut ?')" title="Batalkan" alt="Batalkan"><i class="fas fa-times fa-lg text-danger"></i> </a>
                    @endif
                    @if ($orders->status == 1 && !is_null($orders->payment_photo))
                    <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.admin.changeStatus', [$orders->id, 'payment']) }}" onclick="return confirm('Apakah anda yakin pesanan ini sudah dibayarkan ?')" title="Sudah Bayar" alt="Sudah Bayar"><i class="fas fa-check fa-lg text-warning"></i> </a>
                    @endif
                    @if ($orders->status == 2)
                    <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.admin.changeStatus', [$orders->id, 'shipping']) }}" onclick="return confirm('Apakah anda ingin pesanan dalam proses pengiriman ?')" title="Kirim" alt="Kirim"><i class="fas fa-shipping-fast fa-lg text-info"></i> </a>
                    @endif
                    @if ($orders->status == 3)
                    <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.admin.changeStatus', [$orders->id, 'success']) }}" onclick="return confirm('Apakah anda yakin pesanan telah diterima customer ?')" title="Kirim" alt="Kirim"><i class="fas fa-check fa-lg text-success"></i> </a>
                    @endif
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-icon alert-success alert-dismissible" role="alert">
                        <i class="fas fa-check me-2" aria-hidden="true"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-icon alert-danger alert-dismissible" role="alert">
                        <i class="fas fa-info me-2" aria-hidden="true"></i>
                        {{ session('error') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <tbody>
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
                                <td>{{ number_to_currency($orders->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Discount</th>
                                <td>{{ number_to_currency($orders->discount, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Total</th>
                                <td>{{ number_to_currency($orders->total, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Pembayaran</th>
                                <td>{{ strtoupper($orders->pembayaran) }}</td>
                            </tr>
                            @if($orders->pembayaran != 'cash' && !is_null($orders->payment_photo))
                            <tr>
                                <th>Bukti Transfer</th>
                                <td><a href="{{ $orders->payment_photo }}" class="btn text-primary" target=new>BUKTI TRANSFER</a></td>
                            </tr>
                            @endif
                            <tr>
                                <th>Pengiriman</th>
                                <td>{{ strtoupper($orders->pengiriman) }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                @if ($orders->status == 4)
                                    <td class="font-italic text-success">Pesanan Selesai</td>
                                @elseif (($orders->status == 1) )
                                    @if(is_null($orders->payment_photo))
                                    <td class="font-italic text-warning">Menunggu Pembayaran</td>
                                    @else
                                    <td class="font-italic text-warning">Menunggu Validasi Pembayaran</td>
                                    @endif
                                @elseif (($orders->status == 2) )
                                    <td class="font-italic text-primary">Pesanan Sedang Dikemas</td>
                                @elseif (($orders->status == 3) )
                                    <td class="text-info font-italic">Pesanan Dalam Proses Pengiriman</td>
                                @elseif (($orders->status == 0) )
                                    <td class="text-muted font-italic">Menunggu Verifikasi</td>
                                @else
                                    <td class="text-danger font-italic">Pesanan Dibatalkan</td>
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
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Items Order</h3>
                {{-- ### --}}
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-sm" style="table-layout: fixed;">
                        <thead>
                            <tr>
                                <th width="5%">Photo</th>
                                <th>Product</th>
                                <th>Ukuran</th>
                                <th class="text-center">Stock</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-right">Price</th>
                                <th class="text-right">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr>
                                    <td width="5%"><img src="{{ $item->item->photo }}" class="img-fluid"></td>
                                    <td class="align-middle"><a href="/products/show/{{$item->item_id}}">{{ $item->item->name }}</a></td>
                                    <td class="align-middle">{{ $item->ukuran ?? '-' }}</td>
                                    <td class="text-center align-middle">{{ $item->item->variants->where('name', $item->ukuran)->first()->stock ?? '-' }}</td>
                                    <td class="text-center align-middle">{{ $item->quantity }}</td>
                                    <td class="text-right align-middle">{{ number_to_currency($item->harga,2) }}</td>
                                    <td class="text-right align-middle">{{ number_to_currency(($item->harga * $item->quantity),2) }}</td>
                                    <td class="align-middle text-right">
                                        @if($orders->status == 0 && $item->soft_delete == 0 && ($item->item->stock < $item->quantity))
                                            <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.admin.outOfStock', $item->id) }}" onclick="return confirm('Apakah anda yakin stock kurang dari qty pesanan ?')" title="Out Of Stock" alt="Out Of Stock"><i class="fas fa-times fa-lg text-danger"></i></a>
                                        @elseif ($orders->status == 0 && $item->soft_delete == 0 && ($item->item->stock >= $item->quantity))
                                            <span class="badge badge-success">Avalilable</span>
                                        @else
                                            @if ($item->soft_delete == 1)
                                            <span class="badge badge-danger">Di Batalkan</span>
                                            @else
                                            <span class="badge badge-success">Avalilable</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr class="align-middle">
                                    <th colspan="6" class="text-center">Empty Data</th>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
