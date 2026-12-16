<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NhanVat;

class NhanVatController extends Controller
{
    public function index()
    {
        $dsNhanVat = NhanVat::withCount('chuongs')->orderBy('id')->get();

        return view('admin.nhan-vat.index', compact('dsNhanVat'));
    }
}
