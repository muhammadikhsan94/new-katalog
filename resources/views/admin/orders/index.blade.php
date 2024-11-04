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
                                <th scope="col">Item</th>
                                <th scope="col">User</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Total Price</th>
                                <th scope="col">Date Transaction</th>
                                <th scope="col">Update at</th>
                                <th scope="col">Status</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td><a class="link-dark" href="/admin/products/show/{{ $order->item->id }}">{{ mb_strimwidth($order->item->name, 0, 60, "...") }}</a></td>
                                    <td><a class="link-dark" href="/admin/users/show/{{ $order->user->id }}">{{ $order->user->username }}</a></td>
                                    <td>{{ $order->quantity }}</td>
                                    @php
                                        $totalPrice = $order->item->price * $order->quantity;
                                        @endphp
                                    <td>Rp{{ number_format($totalPrice,2, ',', '.') }}</td>
                                    <td>{{ $order->created_at }}</td>
                                    <td>{{ $order->updated_at }}</td>
                                    @if ($order->status == 'success')
                                        <th class="py-3 text-success">{{ $order->status }}</th>
                                    @elseif (($order->status == 'pending') )
                                        <th class="py-3 text-dark">{{ $order->status }}</th>
                                    @else
                                        <th class="py-3 text-danger">{{ $order->status }}</th>
                                    @endif
                                    <td>
                                        @if ($order->status == 'pending')
                                            <a name="status" class="btn btn-link" onclick="alert('/admin/orders/changeStatus/{{ $order->id }}/success')"><i class="fas fa-check fa-lg text-success"></i> </a>
                                            <a name="status" class="border-0 bg-transparent btn" onclick="alert('/admin/orders/changeStatus/{{ $order->id }}/failed')"><i class="fas fa-times fa-lg text-danger"></i> </a>
                                        @endif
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
