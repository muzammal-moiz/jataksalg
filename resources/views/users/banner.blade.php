@extends('users.layouts.main')
@section('contant')
<div class="content-wrapper">
	<!-- Content area -->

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
							<h1 class="Calendar" style="font-size: 32px; margin-top: -5px;">Banner</h1>
						</div>
					</div>
				</div>
                <div class="col-md-3"></div>
                <div class="col-md-3">
                    <a href="add_banner" class="btn btn-primary w-100">Add Banner</a>
                </div>
			</div>
		</div>

		<div class="row">
				<div class="col-md-12">
					<div class="row">
						@foreach ($banner as $ban)
							<div class="col-md-4 mt-3">
								<div class="card" style="border-radius: 23.99px;margin-bottom: 0px !important;"> 
								<div class="card-body text-center">
								<img src="{{'user/uploads/'.$ban->image}}" name="" alt="image">
								<h4 class="mt-4 text-center">{{$ban->heading}}</h4>
								<p class="mt-3 text-center">{{$ban->dcp}}</p>
								<p class="mt-3 text-center">Button:{{$ban->btn}}</p>
								<div class="row">
									<div class="col-md-6">
										<a href="{{URL::to('update_banner/'.$ban->id)}}"
											class="btn btn-primary text-whait btn btn-info w-100 ">Edit</a>
									</div>
									<div class="col-md-6">
										<a href="{{URL::to('delete_banner/'.$ban->id)}}"
										class="btn btn-danger text-whait btn btn-info w-100" style="background: rgb(209, 29, 29);">Trash</a>
									</div>
								</div>
									</div>
								</div>
							</div>
						@endforeach
					</div>
				</div>
		</div>
	</div>
@endsection