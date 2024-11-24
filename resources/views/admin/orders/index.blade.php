@extends('admin.layouts.app')
@include('__partial.datatable')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Orders</h3>
                {{-- ### --}}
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
                    <table class="table table-striped table-hover" id="table-data" style="width: 100% !important">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Invoice</th>
                                <th>Quantity</th>
                                <th>Total Price</th>
                                <th>Date Transaction</th>
                                <th>Updater Name</th>
                                <th>Status</th>
                                <th width="15%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td><a class="link-dark" href="/admin/users/show/{{ $order->user->id }}">{{ $order->user->username }}</a></td>
                                    <td>{{ $order->invoice }}</td>
                                    <td>{{ array_sum(array_column($order->items->toArray(), 'quantity')) }}</td>
                                    <td>Rp{{ number_format($order->total,2, ',', '.') }}</td>
                                    <td>{{ TglWaktuIndonesia($order->created_at) }}</td>
                                    <td>{{ $order->updater->name ?? "-" }}</td>
                                    @if ($order->status == 4)
                                        <td class="py-3 text-success font-italic">Pesanan Selesai</td>
                                    @elseif (($order->status == 1) )
                                        @if(is_null($order->payment_photo))
                                        <td class="py-3 text-warning font-italic">Menunggu Pembayaran</td>
                                        @else
                                        <td class="py-3 text-warning font-italic">Menunggu Validasi Pembayaran</td>
                                        @endif
                                    @elseif (($order->status == 2) )
                                        <td class="py-3 text-primary font-italic">Pesanan Sedang Dikemas</td>
                                    @elseif (($order->status == 3) )
                                        <td class="py-3 text-info font-italic">Pesanan Dalam Proses Pengiriman</td>
                                    @elseif (($order->status == 0) )
                                        <td class="py-3 text-dark font-italic">Menunggu Verifikasi</td>
                                    @else
                                        <td class="py-3 text-danger font-italic">Pesanan Dibatalkan</td>
                                    @endif
                                    <td class="text-center">
                                        @if ($order->status == 0)
                                        <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.admin.changeStatus', [$order->id, 'failed']) }}" onclick="return confirm('Apakah anda ingin membatalkan pesanan berikut ?')" title="Batalkan" alt="Batalkan"><i class="fas fa-times fa-lg text-danger"></i> </a>
                                        @endif
                                        @if ($order->status == 2)
                                        <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.admin.changeStatus', [$order->id, 'shipping']) }}" onclick="return confirm('Apakah anda ingin pesanan dalam proses pengiriman ?')" title="Kirim" alt="Kirim"><i class="fas fa-shipping-fast fa-lg text-info"></i> </a>
                                        @endif
                                        @if ($order->status == 3)
                                        <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.admin.changeStatus', [$order->id, 'success']) }}" onclick="return confirm('Apakah anda yakin pesanan telah diterima customer ?')" title="Kirim" alt="Kirim"><i class="fas fa-check fa-lg text-success"></i> </a>
                                        @endif
                                        <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.admin.show', $order->id) }}" title="Show" alt="Show"><i class="fas fa-eye fa-lg text-primary"></i> </a>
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
