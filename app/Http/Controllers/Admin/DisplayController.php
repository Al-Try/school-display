<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DisplayController extends Controller
{
    public function index()
    {
        // Tidak perlu ambil data di sini — Livewire yang tangani
        return view('display.index');
    }
}
