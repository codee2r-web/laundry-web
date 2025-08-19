@extends('layouts.app')

@section('back-button')
    <a href="{{ session('user_role') === 'admin' ? url('/admin') : url('/karyawan') }}" 
       class="btn btn-secondary mb-3">⬅ Kembali</a>
@endsection

@section('content')
<div class="card p-4">
    <h3 class="mb-3">Kelola Orders</h3>
    <a href="{{ route('orders.create') }}" class="btn btn-success mb-3">+ Tambah Order</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode Order</th>
                <th>Pelanggan</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Layanan</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                @php
                    $service = DB::table('services')->where('id', $order->service_id)->first();
                @endphp
                <tr>
                    <td>{{ $order->order_code }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->customer_phone }}</td>
                    <td>{{ $order->customer_address }}</td>
                    <td>{{ $service ? $service->name : '-' }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>
                        <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus order ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
