<?php

namespace App\Http\Controllers;

use App\Models\TempatReservasis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TempatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $places = TempatReservasis::all();
        return view('admin.tempat.index', compact(['places']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tempat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            "foto_tempat" =>"required|image|file",
            "nama_tempat" =>"required",
            "harga" =>"required",
            "status" =>"required",
            "kapasitas" =>"required",
            "sarpras"=>"required",
            "deskripsi" =>"required"
        ]);  

        $validateData['foto_tempat'] = $request->file('foto_tempat')->store('project-image');
        TempatReservasis::create($validateData);
        return redirect()->route('tempat.index')->with('success', 'Successfully added a new project');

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
        $data=TempatReservasis::find($id);
        return view('admin.tempat.edit', compact(['data']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = TempatReservasis::find($id);

        if($request->file('foto_tempat')){
            $validateData = $request->validate([
                "nama_tempat" =>"required",
                "harga" =>"required",
                "status" =>"required",
                "kapasitas" =>"required",
                "deskripsi" =>"required",
                "sarpras"=>"required",
            ]);  
            if($request->oldImage){
                Storage::delete($request->oldImage);
            }
            $validateData['foto_tempat']=$request->file('foto_tempat')->store('project-image');
        }
        else{
            $validateData = $request->validate([
                
                "nama_tempat" =>"required",
                "harga" =>"required",
                "status" =>"required",
                "kapasitas" =>"required",
                "deskripsi" =>"required",
                "sarpras"=>"required",
            ]);  
        }

        $data->update($validateData);

        return redirect()->route('tempat.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $places = TempatReservasis::find($id);

        $places->delete();
        return redirect()->route('tempat.index');
    }
}
