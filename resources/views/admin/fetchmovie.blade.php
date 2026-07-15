@extends('admin.head_foot')
@section('title')
    fetch Movie
    @endsection 

  
    @section('content')


<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="card-title mb-0">
                    <i class="mdi mdi-movie-open text-primary"></i>
                    Ticket Confirmed
                </h4>

                <a href="/insertmovie" class="btn btn-primary btn-sm">
                    <i class="mdi mdi-plus"></i> Add Movie
                </a>
            </div>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead class="text-primary">

                  @foreach($movie as $m)
                
    <tr>
        <td>{{ $m->id }}</td>
        <td>{{ $m->name }}</td>
        <td>{{ $m->email }}</td>
        <td>{{ $m->movie_code }}</td>
        <td>{{ $m->duration }} Min</td>
        <td>{{ $m->movie_genres_id }}</td>
        <td>{{ $m->status }}</td>
        <td class="text-center">
            <button class="btn btn-outline-info btn-sm">
                <i class="mdi mdi-eye"></i>
            </button>

            <button class="btn btn-outline-warning btn-sm">
                <i class="mdi mdi-pencil"></i>
            </button>

            <button class="btn btn-outline-danger btn-sm">
                <i class="mdi mdi-delete"></i>
            </button>
        </td>
    </tr>
    @endforeach
                    </thead>

                    <tbody>

                    
                     

                       
                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>

    
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="card-title mb-0">
                    <i class="mdi mdi-movie-open text-primary"></i>
                    Booking Under Review                </h4>

                <a href="/insertmovie" class="btn btn-primary btn-sm">
                    <i class="mdi mdi-plus"></i> Add Movie
                </a>
            </div>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead class="text-primary">

                  @foreach($movie as $m)

    <tr>
        <td>{{ $m->id }}</td>
        <td>{{ $m->name }}</td>
        <td>{{ $m->email }}</td>
        <td>{{ $m->movie_code }}</td>
        <td>{{ $m->duration }} Min</td>
        <td>{{ $m->movie_genres_id }}</td>
        <td>{{ $m->status }}</td>
        <td class="text-center">
            <button class="btn btn-outline-info btn-sm">
                <i class="mdi mdi-eye"></i>
            </button>

            <button class="btn btn-outline-warning btn-sm">
                <i class="mdi mdi-pencil"></i>
            </button>

            <button class="btn btn-outline-danger btn-sm">
                <i class="mdi mdi-delete"></i>
            </button>
        </td>
    </tr>

    @endforeach
                    </thead>

                    <tbody>

                    
                     

                       
                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>

    
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="card-title mb-0">
                    <i class="mdi mdi-movie-open text-primary"></i>
                    Booking Cancelled              </h4>

                <a href="/insertmovie" class="btn btn-primary btn-sm">
                    <i class="mdi mdi-plus"></i> Add Movie
                </a>
            </div>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead class="text-primary">

                  @foreach($movie as $m)


    <tr>
        <td>{{ $m->id }}</td>
        <td>{{ $m->name }}</td>
        <td>{{ $m->email }}</td>
        <td>{{ $m->movie_code }}</td>
        <td>{{ $m->duration }} Min</td>
        <td>{{ $m->movie_genres_id }}</td>
        <td>{{ $m->status }}</td>
        <td class="text-center">
            <button class="btn btn-outline-info btn-sm">
                <i class="mdi mdi-eye"></i>
            </button>

            <button class="btn btn-outline-warning btn-sm">
                <i class="mdi mdi-pencil"></i>
            </button>

            <button class="btn btn-outline-danger btn-sm">
                <i class="mdi mdi-delete"></i>
            </button>
        </td>
    </tr>
    
    @endforeach
                    </thead>

                    <tbody>

                    
                     

                       
                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>
    @endsection 