<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand " href="{{ route('welcome') }}">SneakerLand</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link 
          @if (Route::currentRouteName() == 'welcome') active @endif" aria-current="page" href="{{ route('welcome') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link @if(Route::is('index') || Route::is('show')) active @endif"
          href="{{ route('index') }}">
          Sneakers
          </a>
        </li>
        </li>
      </ul>
    </div>
  </div>
</nav>