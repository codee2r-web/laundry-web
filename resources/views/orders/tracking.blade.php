@extends('layouts.public')

@section('content')
<div class="container d-flex justify-content-center mt-5 mb-5">
    <div class="card shadow-lg w-100 w-md-75">
        <div class="card-header bg-primary text-white text-center">
            <h4>📦 Tracking Order</h4>
        </div>
        <div class="card-body p-3 p-md-4">
            @if($order)
                <h5 class="text-center mb-4">
                    Kode Pesanan: <span class="fw-bold">{{ $order->order_code }}</span>
                </h5>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <tr>
                            <th style="width:40%">Nama Pelanggan</th>
                            <td>{{ $order->customer_name }}</td>
                        </tr>
                        <tr>
                            <th>No. HP</th>
                            <td>{{ $order->customer_phone }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $order->customer_address }}</td>
                        </tr>
                        <tr>
                            <th>Layanan</th>
                            <td>{{ $order->service_name }}</td>
                        </tr>
                        <tr>
                            <th>Harga Layanan</th>
                            <td>Rp{{ number_format($order->service_price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <td>{{ $order->quantity }}</td>
                        </tr>
                        <tr>
                            <th>Total Harga</th>
                            <td class="fw-bold text-success">
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($order->status == 'process')
                                    <span class="badge bg-info text-dark">Proses</span>
                                @elseif($order->status == 'done')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">Tidak diketahui</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            @else
                <div class="alert alert-danger text-center">
                    ❌ Pesanan tidak ditemukan. Periksa kembali kode order Anda.
                </div>
            @endif
        </div>
        <div class="card-footer text-center">
            <a href="/" class="btn btn-secondary w-100 w-md-auto">⬅ Kembali ke Home</a>
        </div>
    </div>
</div>
@endsection
