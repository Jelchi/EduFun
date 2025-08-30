<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>@yield('title')</title>
	<link href="{{asset('assets/css/bootstrap.min.css')}}" rel = "stylesheet">
</head>
<body class = "d-flex flex-column min-vh-100">
	@include('layout.navbar')
	
	<main class="flex-fill">
		@yield('main')
	</main>

	@include('layout.footer')

	<script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>
</body>
</html>