@extends('layouts.app')

@section('back-button')
    <a href="{{ route('services.index') }}" class="btn btn-secondary mb-3">⬅ Kembali</a>
@endsection

@section('content')
<div class="card p-4">
    <h3 class="mb-3">Edit Layanan</h3>
    <form action="{{ route('services.update', $service->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Layanan</label>
            <input type="text" name="name" value="{{ $service->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" value="{{ $service->price }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection
