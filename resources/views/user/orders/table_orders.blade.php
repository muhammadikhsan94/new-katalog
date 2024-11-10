<h4>Orders</h4>
<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Date Transaction</th>
                <th>Total Price</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr class="align-middle">
                    <td>{{ $order->invoice ?? "-" }}</td>
                    <td>{{ TglWaktuIndonesia($order->created_at) }}</td>
                    <td>{{ number_to_currency($order->total,0) }}</td>
                    @if ($order->status == 4)
                        <td class="fst-italic text-success">Pesanan Selesai</td>
                    @elseif (($order->status == 1) )
                        <td class="fst-italic text-warning">Menunggu Pembayaran</td>
                    @elseif (($order->status == 2) )
                        <td class="fst-italic text-primary">Pesanan Sedang Dikemas</td>
                    @elseif (($order->status == 3) )
                        <td class="text-info fst-italic">Pesanan Dalam Proses Pengiriman</td>
                    @elseif (($order->status == 0) )
                        <td class="text-muted fst-italic">Menunggu Verifikasi</td>
                    @else
                        <td class="text-danger fst-italic">Pesanan Dibatalkan</td>
                    @endif
                    <td>
                        @if ($order->status == 0)
                        <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.cust.changeStatus', [$order->id, 'failed']) }}" onclick="return confirm('Apakah anda ingin membatalkan pesanan berikut ?')" title="Batalkan" alt="Batalkan"><i class="fas fa-times fa-lg text-danger"></i> </a>
                        @endif
                        <a name="status" class="border-0 bg-transparent btn" href="{{ route('order.cust.show', $order->id) }}" title="Show" alt="Show"><i class="fas fa-eye fa-lg text-primary"></i> </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
