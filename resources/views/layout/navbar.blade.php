<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">EduFun</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
		
        <li class="nav-item">
          <a class="nav-link mx-3 {{ request() -> is('/') ? 'active' : ''}} aria-current="page"" href="/">Home</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Category
          </a>
          <ul class="dropdown-menu">
            @foreach ($categories as $category)
              <li><a class="dropdown-item" href="/category/{{ $category->id }}">{{ $category->name }}</a></li>
            @endforeach
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link mx-3 {{ @request() -> is('/writers') ? 'active' : ''}}" href = "/writers">Writers</a>
        </li>
		    <li class="nav-item">
          <a class="nav-link mx-3 {{ @request() -> is('/about') ? 'active' : ''}}" href = "/about">About Us</a>
        </li>
		    <li class="nav-item">
          <a class="nav-link mx-3 {{ @request() -> is('/popular') ? 'active' : ''}}" href = "/popular">Popular</a>
        </li>
        <li class="nav-item">
          <a class="nav-link mx-3 {{ @request() -> is('/login') ? 'active' : ''}}" href = "/login">Masuk</a>
        </li>
      </ul>

      {{-- <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form> --}}
    </div>
  </div>
</nav>