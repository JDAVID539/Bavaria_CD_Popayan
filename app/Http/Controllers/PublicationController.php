<?php

namespace App\Http\Controllers;

use App\Models\Publication;

class PublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::orderBy('event_date', 'desc')->get();
        return view('publicacion', compact('publications'));
    }
}
