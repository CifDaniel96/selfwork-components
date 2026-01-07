<x-layout>
<div class="container-fluid bg-body-secondary show-h d-flex align-items-center">
  <div class="container py-5">
    <div class="row align-items-center g-5">
    <div class="sneaker-hero">
        <img class="sneaker-hero-img" src="{{ $sneaker['image'] }}" alt="{{ $sneaker['model'] }}">
    </div>
      <div class="col-12 col-md-6 text-black">
        <small class="text-uppercase text-muted">{{ $sneaker['brand'] }}</small>
        <h1 class="display-5 fw-bold">{{ $sneaker['model'] }}</h1>

        <p class="lead">{{ $sneaker['description'] }}</p>

        <a href="{{ route('index') }}" class="btn btn-outline-dark mt-3">
          Torna indietro
        </a>
      </div>
    </div>
  </div>
</div>
</x-layout>
