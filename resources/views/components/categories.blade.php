<div class="container pt-5">
    <h2 class="text-uppercase fs-5 text-secondary">KATEGORI</h2>
    <hr width="70px">
    <div class="row pb-3">
        @forelse ($category as $item)
            <div class="col-lg-4 col-md-4 col-sm-6 pb-1">
                <a class="text-decoration-none text-secondary" href="{{ url('products/'.$item->title) }}">
                    <div class="cat-item d-flex bg-white align-items-center mb-4">
                        <div class="overflow-hidden" style="width: 100px; height: 100px;">
                            <img class="img-fluid placeholder placeholder-glow" src="{{ $item->photo_url }}" alt="">
                        </div>
                        <div class="flex-fill m-2">
                            <h6>{{ $item->title }}</h6>
                            <small class="text-body">{{ count($item->items) }} Items</small>
                        </div>
                    </div>
                </a>
            </div>
        @empty
        <div class="col" aria-hidden="true">
            <h4 class="text-muted">TIDAK ADA KATEGORI</h4>
        </div>
        @endforelse
    </div>
</div>
