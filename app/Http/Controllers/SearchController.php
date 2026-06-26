<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function search(Request $request) {
        if ($request->ajax()) {
            $output = "";
            $products = Reservasi::where('nomor_reservasi', 'LIKE', '%'.$request->search.'%')->get();
        
            return response()->json(['output' => $products]);
        }

    }
}
