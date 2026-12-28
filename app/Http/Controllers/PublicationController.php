<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function index(): View
    {
        $publications = Publication::latest()->paginate(12);

        return view('publications.index', compact('publications'));
    }
}
