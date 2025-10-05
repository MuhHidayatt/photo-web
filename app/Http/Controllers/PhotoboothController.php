<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoboothController extends Controller
{
    public function index()
    {
        return view('photobooth');
    }

    public function savePhoto(Request $request)
    {
        $data = $request->input('image');
        $image = str_replace('data:image/png;base64,', '', $data);
        $image = str_replace(' ', '+', $image);
        $filename = 'photo_' . time() . '.png';

        Storage::disk('public')->put("photos/$filename", base64_decode($image));

        return response()->json(['success' => true, 'filename' => $filename]);
    }
}

