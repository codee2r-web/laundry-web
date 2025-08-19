@extends('layouts.app')

@section('back-button')
    <a href="{{ session('user_role') === 'admin' ? url('/admin') : url('/karyawan') }}" 
       class="btn btn-secondary mb-3">⬅ Kembali</a>
@endsection

@section('content')
<div class="card p-4">
    <h3 class="mb-3">Daftar Layanan</h3>
    <a href="{{ route('services.create') }}" class="btn btn-primary mb-3">+ Tambah Layanan</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
            <tr>
                <td>{{ $service->name }}</td>
                <td>{{ $service->price }}</td>
                <td>
                    <a href="{{ route('services.edit', $service->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('services.destroy', $service->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
