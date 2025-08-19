@extends('layouts.app')

@section('content')
<div class="row text-center">
    <h2 class="mb-4">Dashboard Karyawan</h2>
    <p class="text-muted">Halo, {{ session('user_name') }} 👋</p>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card p-4 text-center">
            <h5>Kelola Orders</h5>
            <p class="text-muted">Update status pesanan pelanggan.</p>
            <a href="{{ route('orders.index') }}" class="btn btn-primary">Kelola Orders</a>
        </div>
    </div>
</div>
@endsection
