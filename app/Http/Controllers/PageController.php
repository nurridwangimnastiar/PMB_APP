<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SistemPmb;

class PageController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function pmbInfo()
    {
        $sistemPmbs = SistemPmb::all();
        return view('pmb_info', ['sistemPmbs' => $sistemPmbs]);
    }
}