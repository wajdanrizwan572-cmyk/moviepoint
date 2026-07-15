<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MovieModel;
use App\Models\MovieGenre;


class MovieController extends Controller
{
      public function insertmovie()
      {
        $movie = MovieGenre::all();
        return view('admin.insertmovie', compact('movie'));
      }


 public function moviestore(Request $request)
    {
        $type = new MovieModel();
        $type->name = $request->movie_name;
        $type->email = $request->email;
        $type->movie_code = $request->movie_code;
        $type->duration = $request->duration;
        $type->movie_genres_id = $request->movie_genres_id;
        $type->save();

        return redirect()->back()->with('message', 'Movie Added Successfully');
    }




public function fetchmovies()
{
    $movie = MovieModel::all();

    return view('admin.fetchmovie', compact('movie'));
}



}
 