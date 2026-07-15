 @extends('admin.head_foot')
 @section('title')
    Insert Movie Genre
    @endsection 


     @section('content')




<div class="container-fluid">
    <div class="row">

        <div class="col-lg-5 col-md-6 col-sm-12">

            <div class="hpanel">
                <div class="panel-body">

                    <form action="/store" method="POST">
                        @csrf

                        <h4 class="mb-4">
                            <i class="mdi mdi-movie-open text-primary"></i>
                            Movie Genre Form
                        </h4>

                        <div class="form-group mb-3">
                            
                            <input type="text"
                                   class="form-control"
                                   name="genre_name"
                                   placeholder="Enter Movie Genre"
                                   required>
                        </div>

                        <div class="form-group mb-4">
                        
                            <textarea name="description"
                                      class="form-control"
                                      placeholder="Enter Genre Description"
                                      rows="5"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-content-save"></i>
                            Add Movie Genre
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>
</div>                
    @endsection 