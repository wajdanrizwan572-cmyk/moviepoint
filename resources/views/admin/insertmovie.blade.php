@extends('admin.head_foot')
@section('title')
    Insert Movie
    @endsection

    @section('content')
    

<div class="container-fluid">
    <div class="row">

        <div class="col-lg-5 col-md-6 col-sm-12">

            <div class="hpanel">
                <div class="panel-body">

                    <form action="/moviestore" method="post">
                        @csrf

                        <h4 class="mb-4">
                            <i class="mdi mdi-movie-open text-primary"></i>
                            Insert Movie Form
                        </h4>

                        <div class="form-group mb-3">
                            
                            <input type="text"
                                   class="form-control"
                                   name="movie_name"
                                   placeholder="Enter Movie Name"
                                   required>
                        </div>

                      <div class="form-group mb-3">
                            
                            <input type="text"
                                   class="form-control"
                                   name="email"
                                   placeholder="Enter Email"
                                   required>
                        </div>

                          <div class="form-group mb-3">
                            
                            <input type="text"
                                   class="form-control"
                                   name="movie_code"
                                   placeholder="Enter Movie Code"
                                   required>
                        </div>
                          <div class="form-group mb-3">
                            <input type="number"
                             class="form-control"
                              name="duration"
                               placeholder="Enter Duration (Minutes)">
                          
                        </div>

                             <div class="form-group mb-3">
                            
                         

                        <select name="movie_genres_id" id="">

                        <option value="">Choose Movie Genre</option>


                        @foreach($movie as $movie)
                       <option value="{{$movie->id}}">{{$movie->genre_name}}</option>
                       @endforeach
                    



                        </select>

                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-content-save"></i>
                            Insert Movie 
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>
</div>  
    @endsection

    