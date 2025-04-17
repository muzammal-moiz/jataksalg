@extends('users.layouts.main')
@section('contant')
<div class="content">
<div class="container mobile_section">
    <div class="row">
        <div class="col-md-6 col-12">
            <div class="row">
                <div class="col-md-3 col-1">
                    <div class="d-md-none">
                        <button style="padding-left: 0px !important;" class="navbar-toggler sidebar-mobile-main-toggle" type="button">
                            <i class="fas fa-sliders-h" style="color: black;"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-12 col-9" >
                    <h1 class="Calendar" style="font-size: 32px; margin-top: -5px;">Add Pricing</h1>
                </div>
            </div>
        </div>
    </div>
   </div>

   <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card mb-25">
                            <div class="card-body">
                                <div class="row g-3">
                                    <form action="{{URL::to('insert_pricing')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="col-sm-12">
                                            <label for="basicInput" class="form-label">Heading</label>
                                            <input type="text" class="form-control" id="basicInput" name="heading">
                                        </div>
                                        <div class="col-sm-12 mt-4">
                                            <label for="type" class="form-label">Description</label>
                                            <input type="text" class="form-control" id="basicInput" name="dcp">
                                        </div>
                                        <div class="col-sm-12 mt-4">
                                            <label for="type" class="form-label">Price</label>
                                            <input type="text" class="form-control" id="basicInput" name="price">
                                        </div>
                                        <div class="col-sm-12 mt-4">
                                            <label for="type" class="form-label">Starterlist</label>
                                            <textarea type="text" class="form-control" id="basicInput" name="starterlist"></textarea>
                                        </div>
                                        <div class="col-sm-12 mt-4">
                                            <label for="type" class="form-label">Button name</label>
                                            <input type="text" class="form-control" id="basicInput" name="btn">
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-4 mx-auto">
                                                <button class="btn btn-success w-100" type="submit"
                                                    name="add_pricing">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
   </div>
</div>
@endsection