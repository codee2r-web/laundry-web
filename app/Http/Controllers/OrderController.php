<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // List semua order
    public function index()
    {
        $orders = DB::table('orders')->orderByDesc('id')->get();
        return view('orders.index', compact('orders'));
    }

    // Form tambah order
    public function create()
    {
        $services = DB::table('services')->get();
        return view('orders.create', compact('services'));
    }

    // Simpan order baru
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string',
            'customer_phone'   => 'required|string',
            'customer_address' => 'required|string',
            'service_id'       => 'required|integer',
            'quantity'         => 'required|integer|min:1',
            'status'           => 'required|string'
        ]);

        $service = DB::table('services')->where('id', $request->service_id)->first();

        $totalPrice = $service->price * $request->quantity;

        $kodeOrder = strtoupper(Str::random(8));

        DB::table('orders')->insert([
            'order_code'      => $kodeOrder,
            'customer_name'   => $request->customer_name,
            'customer_phone'  => $request->customer_phone,
            'customer_address'=> $request->customer_address,
            'service_id'      => $request->service_id,
            'quantity'        => $request->quantity,
            'total_price'     => $totalPrice,
            'status'          => $request->status,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return redirect()->route('orders.index')->with('success', 'Order berhasil dibuat! Kode: '.$kodeOrder);
    }

    // Form edit order
    public function edit($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        $services = DB::table('services')->get();
        return view('orders.edit', compact('order', 'services'));
    }

    // Update order
    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'service_id' => 'required|integer',
            'status' => 'required|string'
        ]);

        DB::table('orders')->where('id', $id)->update([
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'service_id' => $request->service_id,
            'status' => $request->status,
            'updated_at' => now(),
        ]);

        return redirect()->route('orders.index')->with('success', 'Order berhasil diupdate!');
    }

    // Hapus order
    public function destroy($id)
    {
        DB::table('orders')->where('id', $id)->delete();
        return redirect()->route('orders.index')->with('success', 'Order berhasil dihapus!');
    }

    // Tracking order (akses publik tanpa login)
    public function tracking(Request $request)
    {
        $order = DB::table('orders')
            ->join('services', 'orders.service_id', '=', 'services.id')
            ->select('orders.*', 'services.name as service_name', 'services.price as service_price')
            ->where('order_code', $request->kode)
            ->first();

        return view('orders.tracking', compact('order'));
    }
}
