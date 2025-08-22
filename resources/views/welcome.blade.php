@extends('layouts.app')
@section('title', 'Welcome')
@section('content')

<style>
    /* Efek hover untuk card */
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }

    /* Efek gambar zoom */
    .product-img {
        transition: transform 0.4s ease;
    }
    .product-card:hover .product-img {
        transform: scale(1.1);
    }

    /* Efek carousel fade */
    .carousel-item {
        transition: opacity 0.8s ease-in-out;
    }

    /* Badge posisi */
    .badge-custom {
        position: absolute;
        top: 10px;
        left: 10px;
        padding: 5px 10px;
        font-size: 0.8rem;
    }
    .fade-up {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}
.fade-up.show {
    opacity: 1;
    transform: translateY(0);
}

/* Header kategori grup */
.kategori-header {
    background: linear-gradient(90deg, #f8f9fa, #e9ecef);
    font-weight: bold;
    font-size: 1rem;
    border-bottom: 2px solid #dee2e6;
}

/* List kategori hover */
.list-group-item-action:hover {
    background-color: #f1f3f5;
    transform: translateX(5px);
    transition: all 0.3s ease;
}

/* Card kategori produk */
.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 10px;
}
.product-card:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}
.search-bar-wrapper {
    margin-bottom: 30px; /* Atur jarak sesuai keinginan */
}
</style>

<div class="container mt-3">

    <!-- Carousel -->
    <div id="carouselExample" class="carousel slide mb-5 shadow rounded overflow-hidden" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach ($sliders as $index => $slider)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    <img src="{{ asset('images/carousel/' . $slider) }}" 
                         class="d-block w-100" 
                         alt="Slider {{ $index + 1 }}" 
                         style="max-height: 400px; object-fit: cover;">
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div class="row mb-2">
        <!-- Kategori Grup -->
       <div class="col-md-2">
        <div class="list-group shadow-sm rounded">
            <div class="p-3 kategori-header">📂 Kategori Grup</div>
            @foreach ($category_grup as $grup)
                <a href="{{ route('welcome', ['category_grup_id' => $grup->id]) }}" 
                   class="list-group-item list-group-item-action d-flex flex-column align-items-start">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa fa-tag text-primary"></i> 
                        <span>{{ $grup->namagrup }}</span>
                    </div>
                    <small class="badge bg-secondary mt-2">{{ $grup->total_stok }}</small>
                </a>
            @endforeach
        </div>
    </div>

        <!-- Kategori Produk -->
  <!-- Search + Produk -->
    <div class="col-md-10">
        <!-- Search Bar -->
        <div class="row mb-3">
                <div class="col-12 d-flex justify-content-end">
                    <div class="search-bar-wrapper">
                    <form method="GET" action="{{ route('welcome') }}" class="d-flex align-items-center">
                        <input type="text" name="search" 
                            value="{{ request('search') }}" 
                            class="form-control me-2" 
                            placeholder="Cari kategori...">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>
                     </div>
                </div>
            </div>

        <!-- Daftar Produk -->
        <div class="row mb-10">
            @foreach ($categories as $category)
                <div class="col-md-6 col-lg-4 mb-5">
                    <a href="{{ route('shop.index', ['category_id' => $category->id]) }}" class="text-decoration-none text-dark">
                        <div class="card border-0 shadow-sm product-card">
                            <div style="height: 200px; display: flex; align-items: center; justify-content: center; background: #fff;">
                                <img src="{{ productImage($category->image) }}" 
                                     class="img-fluid product-img"
                                     alt="{{ $category->name }}">
                            </div>
                            <div class="card-body text-center">
                                <h5 class="fw-bold">{{ $category->name }}</h5>
                                <small class="text-muted">{{ $category->category_grup_name }}</small>
                                <div class="d-flex justify-content-between align-items-start mt-3">
                                    <div>
                                        <span class="badge bg-secondary">{{ $category->total_stok }} Kg</span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-1 justify-content-end">
                                        @if(!empty($category->settings))
                                            @foreach($category->settings as $setting)
                                                @if($setting->total_stok > 0)
                                                    <span class="badge bg-primary">
                                                        {{ $setting->setting_name }}: {{ $setting->total_stok }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>



    <!-- Produk Baru -->
    <div class="row my-5">
        <div class="col-12 text-center mb-4">
            <h3 class="fw-bold text-primary">PRODUCT BARU</h3>
            <p class="text-muted">Produk terbaru yang siap kamu miliki</p>
        </div>
        @foreach ($hotProducts as $hotProduct)
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card border-0 shadow-sm position-relative product-card">
                    <span class="badge bg-danger badge-custom">NEW</span>
                    <div class="overflow-hidden" style="height: 200px;">
                        <img src="{{ productImage($hotProduct->image) }}" 
                             class="card-img-top img-fluid product-img" 
                             alt="{{ $hotProduct->name }}">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="fw-bold">{{ $hotProduct->name }}</h5>
                        <p class="text-success fw-bold">Rp {{ number_format($hotProduct->price, 0, ',', '.') }}</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('shop.show', $hotProduct->slug) }}" 
                               class="btn btn-sm text-white flex-fill" style="background-color: coral">
                                <i class="fa fa-cart-plus" ></i> Beli
                            </a>
                            <a href="#" class="btn btn-sm btn-outline-success flex-fill">
                                <i class="fa fa-gift"></i> Sample Gratis
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@if(session('order_id'))
<!-- Modal -->
<div class="modal fade" id="orderSuccessModal" tabindex="-1" aria-labelledby="orderSuccessLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3 shadow">
      <div class="modal-header">
        <h5 class="modal-title" id="orderSuccessLabel">Order Success</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <h3>🎉 Thank you, your order is placed!</h3>
        <p>Order No: 
            <strong>{{ \App\Order::find(session('order_id'))->order_no }}</strong>
        </p>
        <a href="{{ route('orders.report', session('order_id')) }}" class="btn btn-primary">
            Download Purchase Order
        </a>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        var modal = new bootstrap.Modal(document.getElementById('orderSuccessModal'));
        modal.show();
    });
</script>
@endif

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const elements = document.querySelectorAll('.fade-up');
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
            }
        });
    }, { threshold: 0.2 });

    elements.forEach(el => observer.observe(el));
});
</script>
@endsection
