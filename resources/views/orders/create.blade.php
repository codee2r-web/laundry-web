@extends('layouts.app')

@section('back-button')
    <a href="{{ route('orders.index') }}" class="btn btn-secondary mb-3">⬅ Kembali</a>
@endsection

@section('content')
<div class="card p-4">
    <h3 class="mb-3">Tambah Order</h3>
    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>No. HP</label>
            <input type="text" name="customer_phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="customer_address" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Layanan</label>
            <select name="service_id" class="form-control" required>
                @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }} - Rp{{ number_format($service->price, 0, ',', '.') }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Jumlah (kg/item)</label>
            <input type="number" name="quantity" class="form-control" min="1" value="1" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pending">Pending</option>
                <option value="process">Process</option>
                <option value="done">Done</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
