@extends('layouts.app')

@section('content')
<div class="row text-center">
    <h2 class="mb-4">Dashboard Admin</h2>
    <p class="text-muted">Halo, {{ session('user_name') }} 👋</p>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card p-4 text-center">
            <h5>Kelola Services</h5>
            <p class="text-muted">Tambah, edit, dan hapus layanan laundry.</p>
            <a href="{{ route('services.index') }}" class="btn btn-primary">Kelola Services</a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 text-center">
            <h5>Kelola Orders</h5>
            <p class="text-muted">Lihat dan atur pesanan pelanggan.</p>
            <a href="{{ route('orders.index') }}" class="btn btn-primary">Kelola Orders</a>
        </div>
    </div>
</div>
@endsection
