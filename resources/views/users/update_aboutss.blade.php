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
                    <h1 class="Calendar" style="font-size: 32px; margin-top: -5px;">Update Banner</h1>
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
                                    <form action="{{URL::to('updateabout')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="col-sm-12">
                                            <label for="basicInput" class="form-label">Main Heading</label>
                                            <input type="text" class="form-control" id="basicInput" value="{{$about->heading}}" name="heading">
                                        </div>
                                        <input type="hidden" name="id" value="{{$about->id}}">
                                        <div class="col-sm-12 mt-4">
                                            <label for="type" class="form-label">Description</label>
                                            <input type="text" class="form-control" id="basicInput" value="{{$about->dcp}}" name="dcp">
                                        </div>
                                        <div class="col-sm-12 mt-4">
                                            <label for="type" class="form-label">Button name</label>
                                            <input type="text" class="form-control" id="basicInput" value="{{$about->btn}}" name="btn">
                                        </div>
                                        <div class="col-sm-12 mt-4">
                                            <label for="type" class="form-label">Heading1</label>
                                            <input type="text" class="form-control" id="basicInput" value="{{$about->Heading1}}" name="Heading1">
                                        </div>
                                        <div class="col-sm-12 mt-4">
                                            <label for="type" class="form-label">Heading2</label>
                                            <input type="text" class="form-control" id="basicInput" value="{{$about->Heading2}}" name="Heading2">
                                        </div>
                                        <div class="col-sm-12 mt-4">
                                            <label for="type" class="form-label">Heading3</label>
                                            <input type="text" class="form-control" id="basicInput" value="{{$about->Heading3}}" name="Heading3">
                                        </div>
                                        <div class="col-sm-12 mt-4">
                                            <label for="type" class="form-label">Heading4</label>
                                            <input type="text" class="form-control" id="basicInput" value="{{$about->Heading4}}" name="Heading4">
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-4 mx-auto">
                                                <button class="btn btn-success w-100" type="submit"
                                                    name="update_about">Submit</button>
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