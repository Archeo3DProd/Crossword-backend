<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CrosswordController extends Controller
{
    public function show($id) {
        $grid = \App\Models\CrosswordGrid::with('words')->findOrFail($id);

        return response()->json([
            'title' => $grid->title,
            'words' => $grid->words,
        ]);
    }
}
