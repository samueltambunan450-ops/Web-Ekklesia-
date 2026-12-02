<?php

namespace App\Http\Controllers;

use App\Models\GalleryPhoto;

class GalleryController extends Controller
{
    public function index()
    {
        $photos = GalleryPhoto::with('activity')
            ->orderBy('taken_at', 'desc')
            ->paginate(12);

        return view('gallery', compact('photos'));
    }
}
