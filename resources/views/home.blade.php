@extends('layout.app')
@section('title', 'Home Page')
@section('main')
	<div class = "w-100">
		<img src="{{asset('assets/img/1.jpeg')}}" style="height: 40vh; width: 100%; object-fit: cover;" alt="banner">
	</div>
	
	<div class="container mt-4">
		<h1 class="p-3">Selamat datang</h1>
		@foreach ($courses as $course)
			<div>
				<div class="row mb-4 p-3 rounded align-items-center">
                <div class="col-md-4">
                    <img src="{{ asset($course->banner) }}" alt="{{ $course->name }}" class="img-fluid rounded">
                </div>
                <div class="col-md-8">
                    <h5><strong>{{ $course->name }}</strong></h5>
                    <small>{{ $course->date }} | by {{ $course->writer?->name ?: 'N/A' }} </small>
                    <p class="mt-2">{{ $course->desc }}</p>
					<div class="d-flex justify-content-end">
                    	<a href="/course-{{ $course->id }}" class="btn btn-dark btn-sm">read more...</a>
					</div>
                </div>
            </div>

			</div>
		@endforeach
	</div>
@endsection