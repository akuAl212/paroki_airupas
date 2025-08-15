<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function uploadTrix(Request $request)
    {
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('trix-images', 'public');
            return response()->json([
                'success' => true,
                'url' => asset('storage/' . $path),
            ]);
        }

        return response()->json(['success' => false], 400);
    }
}
