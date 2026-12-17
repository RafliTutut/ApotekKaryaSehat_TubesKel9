<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function home()
    {
        return view('welcome');
    }

    public function index(Request $request)
    {
        return view('medicines.index');
    }

    public function show($id)
    {
        return view('medicines.show', compact('id'));
    }

    public function info()
    {
        return view('pharmacy-info');
    }
}