<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    // List semua layanan
    public function index()
    {
        $services = DB::table('services')->get();
        return view('services.index', compact('services'));
    }

    // Form tambah layanan
    public function create()
    {
        return view('services.create');
    }

    // Simpan layanan baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric'
        ]);

        DB::table('services')->insert([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Form edit layanan
    public function edit($id)
    {
        $service = DB::table('services')->where('id', $id)->first();
        return view('services.edit', compact('service'));
    }

    // Update layanan
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric'
        ]);

        DB::table('services')->where('id', $id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'updated_at' => now(),
        ]);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil diupdate!');
    }

    // Hapus layanan
    public function destroy($id)
    {
        DB::table('services')->where('id', $id)->delete();
        return redirect()->route('services.index')->with('success', 'Layanan berhasil dihapus!');
    }
}
