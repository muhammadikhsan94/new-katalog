<h4>Orders</h4>
<div class="table-responsive">
  <table class="table table-striped table-sm">
    <thead class="">
      <tr>
        <th scope="col">User</th>
        <th scope="col">Total Price</th>
        <th scope="col">Date Transaction</th>
        <th scope="col">Update at</th>
        <th scope="col">Status</th>
        <th></th>
      </tr>
    </thead>
    <tbody class="">
      @foreach ($orders as $order)
        <tr>
          <td class="py-3"><a class="link-dark" href="/admin/users/show/{{ $order->user->id }}">{{ $order->user->username }}</a></td>
          <td class="py-3">Rp{{ number_format($order->total,2, ',', '.') }}</td>
          <td class="py-3">{{ $order->created_at }}</td>
          <td class="py-3">{{ $order->updated_at }}</td>
          @if ($order->status == 3)
              <th class="py-3 text-success">Pesanan Selesai</th>
          @elseif (($order->status == 1) )
              <th class="py-3 text-dark">Pesanan Sedang Dikemas</th>
              @elseif (($order->status == 2) )
                  <th class="py-3 text-dark">Pesanan Dalam Proses Pengiriman</th>
          @elseif (($order->status == 0) )
              <th class="py-3 text-dark">Menunggu Verifikasi</th>
          @else
              <th class="py-3 text-danger">Pesanan Dibatalkan</th>
          @endif
          <td>
            @if ($order->status == 0)
              <a name="status" class="border-0 bg-transparent btn" onclick="alert('/admin/orders/changeStatus/{{ $order->id }}/success')"><i class="fas fa-check-lg fs-3 text-success"></i> </a>
              <a name="status" class="border-0 bg-transparent btn" onclick="alert('/admin/orders/changeStatus/{{ $order->id }}/failed')"><i class="fas fa-x text-danger fs-3"></i> </a>
            @endif
          </td>
        </tr>
      @endforeach

    </tbody>
  </table>
    @if ($orders->hasPages())
      <div class="card-footer">
        {{ $orders->links() }}
      </div>
    @endif
</div>
