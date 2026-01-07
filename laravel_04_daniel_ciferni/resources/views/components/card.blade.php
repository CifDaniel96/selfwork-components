<div class="card h-100 border-0 shadow-sm sneaker-card">
    <img 
        src="{{ $sneaker['image'] }}" 
        class="card-img-top sneaker-img" 
        alt="{{ $sneaker['model'] }}"
    >

    <div class="card-body d-flex flex-column">
        <small class="text-muted text-uppercase">
            {{ $sneaker['brand'] }}
        </small>

        <h5 class="mt-1 fw-bold">
            {{ $sneaker['model'] }}
        </h5>

        <div class="mt-auto d-flex justify-content-between align-items-center my-auto">
            <span class="fw-bold fs-5 text-center ">
                 {{ $sneaker['caption'] }}
            </span>

        <a href="{{ route('show', ['id' => $sneaker['id']]) }}" class="btn btn-dark btn-sm">
            Dettagli
        </a>

        </div>
    </div>
</div>
