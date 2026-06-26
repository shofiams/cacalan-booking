<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    
    public function index()
{
    // Menentukan tanggal awal bulan dan akhir bulan berjalan
    $start_date = date('Y-m-01'); // Tanggal pertama bulan berjalan
    $end_date = date('Y-m-t'); // Tanggal terakhir bulan berjalan

    // Query untuk mengambil data tempat reservasi
    $datas = DB::table('tempat_reservases') // Mengambil data dari tabel 'tempat_reservases'
        ->leftJoin('reservasis', 'tempat_reservases.id', '=', 'reservasis.tempat_reservasi_id') // Join dengan tabel 'reservasis'
        ->select(
            'tempat_reservases.nama_tempat', // Nama tempat reservasi
            DB::raw('COALESCE(COUNT(reservasis.tempat_reservasi_id), 0) as jumlah'), // Jumlah reservasi
            DB::raw('COALESCE(SUM(reservasis.jumlah_hari), 0) as jumlah_hari'), // Total hari reservasi
            DB::raw('COALESCE(SUM(tempat_reservases.harga * reservasis.jumlah_hari), 0) as harga'), // Total harga
            DB::raw('COALESCE(SUM(reservasis.jumlah_orang), 0) as jumlah_tamu') // Total jumlah tamu
        )
        ->groupBy('tempat_reservases.nama_tempat', 'tempat_reservases.harga') // Mengelompokkan data berdasarkan nama tempat dan harga
        ->whereDate('reservasis.tanggal_reservasi', '>=', $start_date) // Filter berdasarkan tanggal awal bulan
        ->whereDate('reservasis.tanggal_reservasi', '<=', $end_date) // Filter berdasarkan tanggal akhir bulan
        ->where('reservasis.status', '=', 'Terverifikasi') // Filter hanya data dengan status "Terverifikasi"
        ->get(); // Eksekusi query dan ambil hasilnya sebagai collection

    // Menghitung total pendapatan dari semua tempat
    $totalPendapatan = $datas->sum('harga');

    // Menghitung total tamu dari semua tempat
    $totalTamu = $datas->sum('jumlah_tamu');

    // Mengirim data ke view 'admin.dashboard.index'
    return view('admin.dashboard.index', compact('datas', 'totalPendapatan', 'totalTamu'));
}

    
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
