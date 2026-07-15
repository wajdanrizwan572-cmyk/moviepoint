@extends('admin.head_foot')
@section('title')
    main
@endsection

@section('content')
 <div class="container-fluid">
    <div class="row">

        <div class="col-lg-6 col-md-8 col-sm-12">

            <div class="hpanel">
                <div class="panel-body">

                    <form action="#" id="loginForm">

                        <div class="row">

                            <div class="form-group col-lg-12">
                                <label>Username</label>
                                <input class="form-control">
                            </div>

                            <div class="form-group col-lg-6">
                                <label>Password</label>
                                <input type="password" class="form-control">
                            </div>

                            <div class="form-group col-lg-6">
                                <label>Repeat Password</label>
                                <input type="password" class="form-control">
                            </div>

                            <div class="form-group col-lg-6">
                                <label>Email Address</label>
                                <input class="form-control">
                            </div>

                            <div class="form-group col-lg-6">
                                <label>Repeat Email Address</label>
                                <input class="form-control">
                            </div>

                        </div>

                        <button class="btn btn-success loginbtn">Register</button>
                        <button class="btn btn-default">Cancel</button>

                    </form>

                </div>
            </div>

        </div>

    </div>
</div>
@endsection