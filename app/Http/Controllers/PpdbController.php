<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Ppdb;


class PpdbController extends Controller
{
    public function store(Request $request)
{
    Ppdb::create($request->all());
    return redirect('/')->with('success','Pendaftaran berhasil');
}
}
