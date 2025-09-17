<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TuController extends Controller
{
    public function index()
    {
        // URLs externas de imágenes de ejemplo (puedes usar cualquier URL)
        $images = [
            'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=380&h=280&fit=crop',
            'https://images.unsplash.com/photo-1560066984-138dadb4c035?w=380&h=280&fit=crop',
            'https://images.unsplash.com/photo-1593811167562-9cef47bfc5d7?w=380&h=280&fit=crop',
            'https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?w=380&h=280&fit=crop',
            'https://images.unsplash.com/photo-1637000577846-93e18c9b2712?w=380&h=280&fit=crop',
            'https://images.unsplash.com/photo-1570172619644-dfd03ed5d7d0?w=380&h=280&fit=crop'
        ];

        return view('galeria', compact('images'));
    }
}