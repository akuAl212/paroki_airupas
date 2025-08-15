<?php

// app/Http/Controllers/SaranaPublikController.php

namespace App\Http\Controllers;

use App\Models\SaranaPrasarana;

class SaranaPublikController extends Controller
{
    public function index()
    {
        $data = SaranaPrasarana::all();
        return view('sarana_prasarana', compact('data'));
    }
}
