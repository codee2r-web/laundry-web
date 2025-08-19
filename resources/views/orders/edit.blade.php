@extends('layouts.app')

@section('back-button')
    <a href="{{ route('orders.index') }}" class="btn btn-secondary mb-3">⬅ Kembali</a>
@endsection

@section('content')
<div class="card p-4">
    <h3 class="mb-3">Edit Order</h3>
    <form action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" name="customer_name" value="{{ $order->customer_name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Layanan</label>
            <select name="service_id" class="form-control" required>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" {{ $order->service_id == $service->id ? 'selected' : '' }}>
                        {{ $service->name }} - Rp{{ $service->price }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="process" {{ $order->status == 'process' ? 'selected' : '' }}>Process</option>
                <option value="done" {{ $order->status == 'done' ? 'selected' : '' }}>Done</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection
