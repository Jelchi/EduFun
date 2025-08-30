@extends('layout.app')
@section('title', 'Writer Page')
@section('main')
	 <div class="container py-4">
        <div class="mb-4 d-flex align-items-center gap-3">
            <img src="{{ asset($writer->profile) }}" class="rounded-circle" width="60" height="60"
                alt="{{ $writers->name }}">
            <div>
                <h5 class="mb-0">{{ $writer->name }}</h5>
                <small class="text-muted">Spesialis {{ $writer->category->name }}</small>
            </div>
        </div>


        @foreach ($courses as $course)
            <div class="row mb-4 p-3 rounded align-items-center">
                <div class="col-md-4">
                    <img src="{{ asset($course->banner) }}" alt="{{ $course->name }}" class="img-fluid rounded">
                </div>
                <div class="col-md-8">
                    <h5><strong>{{ $course->name }}</strong></h5>
                    <small>{{ $course->date }} | by
                        {{ $course->writer->name }}</small>
                    <p class="mt-2">{{ $course->description }}</p>
                    <a href="/course/{{ $course->id }}" class="btn btn-dark btn-sm">read more...</a>
                </div>
            </div>
        @endforeach
    </div>

@endsection