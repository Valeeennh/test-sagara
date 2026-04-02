<?php

namespace App\Http\Controllers;
use \Models\Data;
use Illuminate\Http\Request;

class DataController extends Controller
{
   public function index(){
    $data = Data::all();
   return view('welcome', compact('data'));
    }

   public function store(Request $request) {
        Data::create([$request->all()]);
        return back();
    }

    public function destroy(Data $data){
        $data->delete();
        return back();
    }
}
