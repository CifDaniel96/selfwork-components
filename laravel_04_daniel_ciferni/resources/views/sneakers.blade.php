<x-layout>
    <section class="body-sneakers">
    <div class="container py-5">
        <h1 class="mb-4 text-danger">Sneakers</h1>

        <div class="row">
            @foreach ($sneakers as $sneaker)
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <x-card :sneaker="$sneaker" />
                </div>
            @endforeach
        </div>
    </div>
    </section>
</x-layout>
