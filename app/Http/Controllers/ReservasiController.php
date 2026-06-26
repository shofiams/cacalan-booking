<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\TempatReservasis;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use PhpParser\Node\Stmt\Return_;

class ReservasiController extends Controller
{
   
    
    public function index()
    {
        //dd($jadwal);
        $reservasis= Reservasi::orderBy('id', 'desc')->get();
        $tempats = TempatReservasis::all();
        return view('admin.reservasi.index', compact('reservasis', 'tempats'));
    }

    
    public function create()
    {
        $places =TempatReservasis::all();
        return view('admin.reservasi.create', compact(['places']));

    }

    

    public function store(Request $request)
    {
        $validateData = $request->validate([
            "nama_penyewa" =>"required",
            "tempat_reservasi_id" =>"required",
            "tanggal_reservasi" =>"required",
            "jumlah_hari" =>"required",
            "nama_kegiatan" =>"required",
            "jumlah_orang" =>"required", 
            
        ]);  

        
        //dd($request);
        $validateData["nomor_reservasi"] = "INV".date('Y').''.date('m').''.date('d').''.date('H').''.date('i').''.date('s');
        $validateData["status"] = "Belum Verifikasi";
        Reservasi::create($validateData);
        return redirect()->route('reservasi.index')->with('success', 'Successfully added a new project');

    }

    
    public function show(string $id)
    {
        //
    }

 
    public function edit(string $id)
    {
        $data=Reservasi::find($id);
        $places=TempatReservasis::all();
        return view('admin.reservasi.edit', compact('data', 'places'));
    }

    public function update(Request $request, string $id)
    {
        $reservasi = Reservasi::find($id);
        $validateData['status'] = 'Terverifikasi';
        $reservasi->update($validateData);
        return redirect()->route('reservasi.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    
}
