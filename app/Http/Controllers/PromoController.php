<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view('admin.promo.index', compact(['promos']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            "Foto_promo" =>"required|image|file",
            "nama_promo" =>"required",
            "presentase" =>"required",
            "deskripsi" =>"required"
        ]); 

        $validateData["Foto_promo"] = $request->file('Foto_promo')->store('promo-image');
        
        Promo::create($validateData);
        return redirect()->route('promo.index')->with('success', 'Successfully added a new project');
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
        $data=Promo::find($id);
        return view('admin.promo.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Promo::find($id);

        if($request->file('Foto_promo')){
            $validateData = $request->validate([
                "Foto_promo" =>"required|image|file",
                "nama_promo" =>"required",
                "presentase" =>"required",
                "deskripsi" =>"required",
            ]);  
            if($request->old_Foto_promo){
                Storage::delete($request->old_Foto_promo);
            }
            $validateData['Foto_promo']=$request->file('Foto_promo')->store('promo-image');
        }
        else{
            $validateData = $request->validate([
                "nama_promo" =>"required",
                "presentase" =>"required",
                "deskripsi" =>"required",
            ]);  
        }

        $data->update($validateData);

        return redirect()->route('promo.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $promo = Promo::find($id);

        $promo->delete();
        return redirect()->route('promo.index');
    }
}
