<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    
   
    public function index(Request $request)
{
    // Cek apakah ada input tanggal dari request
    if ($request->input()) {
        $start_date = $request->tanggal_mulai; // Tanggal mulai dari input
        $end_date = $request->tanggal_akhir; // Tanggal akhir dari input

        // Query database berdasarkan tanggal input
        $datas = DB::table('tempat_reservases')
            ->leftJoin('reservasis', 'tempat_reservases.id', '=', 'reservasis.tempat_reservasi_id')
            ->select(
                'tempat_reservases.nama_tempat',
                DB::raw('COUNT(reservasis.tempat_reservasi_id) as jumlah'), // Hitung jumlah reservasi
                DB::raw('SUM(reservasis.jumlah_hari) as jumlah_hari'), // Total jumlah hari reservasi
                DB::raw('(tempat_reservases.harga * SUM(reservasis.jumlah_hari)) AS harga') // Total pendapatan
            )
            ->groupBy('tempat_reservases.nama_tempat', 'harga', 'jumlah_hari') // Kelompokkan data
            ->whereDate('reservasis.tanggal_reservasi', '>=', $start_date) // Filter tanggal mulai
            ->whereDate('reservasis.tanggal_reservasi', '<=', $end_date) // Filter tanggal akhir
            ->where('reservasis.status', '=', 'Terverifikasi') // Hanya reservasi terverifikasi
            ->get();
    } else {
        // Default: gunakan tanggal awal dan akhir bulan berjalan
        $start_date = date('Y-m-01'); // Tanggal awal bulan
        $end_date = date('Y-m-t'); // Tanggal akhir bulan

        // Query database berdasarkan bulan berjalan
        $datas = DB::table('tempat_reservases')
            ->leftJoin('reservasis', 'tempat_reservases.id', '=', 'reservasis.tempat_reservasi_id')
            ->select(
                'tempat_reservases.nama_tempat',
                DB::raw('COUNT(reservasis.tempat_reservasi_id) as jumlah'), // Hitung jumlah reservasi
                DB::raw('SUM(reservasis.jumlah_hari) as jumlah_hari'), // Total jumlah hari reservasi
                DB::raw('(tempat_reservases.harga * SUM(reservasis.jumlah_hari)) AS harga') // Total pendapatan
            )
            ->groupBy('tempat_reservases.nama_tempat', 'harga', 'jumlah_hari') // Kelompokkan data
            ->whereDate('reservasis.tanggal_reservasi', '>=', $start_date) // Filter tanggal mulai
            ->whereDate('reservasis.tanggal_reservasi', '<=', $end_date) // Filter tanggal akhir
            ->where('reservasis.status', '=', 'Terverifikasi') // Hanya reservasi terverifikasi
            ->get();
    }

    // Hitung total pendapatan dari semua data
    $totalPendapatan = $datas->sum('harga');

    // Kirim data ke view untuk ditampilkan
    return view('admin.report.index', compact('datas', 'start_date', 'end_date', 'totalPendapatan'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
