<?php

namespace App\Http\Controllers;

use App\Models\Scholar;
use Illuminate\View\View;

class ScholarController extends Controller
{
    public function index(): View
    {
        $scholars = Scholar::orderBy('birth_ah')->orderBy('id')->get();

        return view('scholars.index', compact('scholars'));
    }

    public function show(Scholar $scholar): View
    {
        $scholar->load(['teachings', 'quotes', 'students', 'works', 'sources', 'claimChecks']);

        return view('scholars.show', compact('scholar'));
    }
}
