<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Reservasi;
use App\Models\TempatReservasis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class homepageController extends Controller
{
    public function index(){
        $tempat = TempatReservasis::all();
        $promo = Promo::all();
        return view('landingpage.homepage', ['datas'=>$tempat, 'promos'=>$promo]);


    }
    public function booking(){

        $places = TempatReservasis::all();
        return view('landingpage.reservasi.formbooking', compact(['places']));
    }

    public function order(Request $request){

        $validateData = $request->validate([
            "nama_penyewa" =>"required",
            "tempat_reservasi_id" =>"required",
            "tanggal_reservasi" =>"required",
            "jumlah_hari" =>"required",
            "nama_kegiatan" =>"required",
            "jumlah_orang" =>"required", 
            
        ]);  

        $validateData["nomor_reservasi"] = "INV".date('Y').''.date('m').''.date('d').''.date('H').''.date('i').''.date('s');
        $validateData["status"] = "Belum Verifikasi";
        //dd($validateData);
        Reservasi::create($validateData);
        return redirect()->route('invoice', $validateData['nomor_reservasi'])->with('success', 'Successfully added a new project');

    }

    public function detail(string $id){
        $jadwal=DB::table('reservasis')->join('tempat_reservases', 'reservasis.tempat_reservasi_id', '=','tempat_reservases.id')->select('reservasis.tanggal_reservasi','tempat_reservases.nama_tempat','tempat_reservases.id')->where('tempat_reservases.id', '=', $id)->where('reservasis.status', 'Terverifikasi')->get();

        $data = TempatReservasis::find($id);
        return view("landingpage.reservasi.detail",compact('data','jadwal'));
    }
    public function invoice(string $inv){
        $getData=DB::table('reservasis')->select('*')->where('nomor_reservasi', $inv)->get();
        $data = Reservasi::findOrFail($getData[0]->id);
        //dd($data[0]->id);
        return view('landingpage.reservasi.invoice', compact('data'));
    }

    public function updatestatus(Request $request, string $id)  {
        $reservasi = Reservasi::find($id);
        $validateData['status'] = 'Terverifikasi';
        $reservasi->update($validateData);
        return redirect()->route('reservasi.index');
        
    }
}
