<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class TotalOmsetController extends Controller
{
    /** Halaman Total Omset — menampilkan ringkasan omset hari ini. */
    public function show(): View
    {
        return view('owner.total_omset');
    }
}
