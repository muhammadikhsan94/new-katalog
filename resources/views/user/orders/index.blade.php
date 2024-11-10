@extends('user.layout')
@section('content.user')
    <div class="container mt-5">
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
        @include('user.orders.table_orders')
    </div>
@endsection
