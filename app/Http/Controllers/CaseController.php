<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MovieGenre;

class MovieGenreController extends Controller
{
    public function typeform()
    {
        return view('admin.insertmoviegenre');
    }

    public function GenreStore(Request $request)
    {
        $genre = new MovieGenre();

        $genre->genre_name = $request->genre_name;
        $genre->description = $request->description;
        $genre->status = 'active';

        $genre->save();

        return redirect()->back()->with('message', 'Movie Genre Added Successfully');
    }
}