@extends('layouts.app')

@section('title', 'Shop')

@section('content')
<div class="container mt-4">

    {{-- Judul + gambar kategori --}}
    @if($category)
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
            <div>
                <h2 class="fw-bold mb-0 text-primary">{{ $category->name }}</h2>
                <small class="text-muted">Bahan {{ $category->name }}</small>
            </div>
            @if($category->image)
                <img src="{{ productImage($category->image) }}" 
                     alt="{{ $category->name }}" 
                     class="rounded shadow-sm border"
                     style="height: 200px; width: auto; object-fit: contain;">
            @endif
        </div>
    @else
        <h2 class="fw-bold mb-4 text-primary border-bottom pb-2">Semua Produk</h2>
    @endif

    {{-- Dropdown filter --}}
    <div class="mb-4">
        <form method="GET" action="{{ route('shop.index') }}" 
              class="row g-2 align-items-center justify-content-end">
            @if($category)
                <input type="hidden" name="category_id" value="{{ $category->id }}">
            @endif

            <label for="namasetting" class="col-auto fw-semibold text-secondary">Nama Setting:</label>
            <div class="col-auto">
                <select id="namasetting" name="namasetting" 
                        class="form-select form-select-sm border-primary" 
                        onchange="this.form.submit()">
                    <option value="">-- Semua Setting --</option>
                    @foreach($productSettings as $setting)
                        <option value="{{ $setting->namasetting }}" {{ $namasetting == $setting->namasetting ? 'selected' : '' }}>
                            {{ $setting->namasetting }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    {{-- Daftar produk --}}
    <div class="row">
        @forelse($products as $product)
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                    <div class="overflow-hidden" style="height: 200px;">
                        <img src="{{ productImage($product->image) }}" 
                             class="card-img-top p-2 bg-light" 
                             alt="{{ $product->name }}" 
                             style="object-fit: contain; height: 100%; width: 100%;">
                    </div>
                        <div class="card-body d-flex flex-column">
                       <h5 class="fw-bold mb-1 text-dark">
                            {{ $product->name }} - {{ $product->namasetting }}
                        </h5>

                        <p class="mt-2 mb-3 text-success fw-bold">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        {{-- stok perwarna --}}
                        @if(isset($stokPerWarna[$product->id]))
                            <div class="mb-2">
                                <ul class="ps-3 mb-0">
                                    @foreach($stokPerWarna[$product->id] as $stok)
                                        <li style="font-size: 12px;">
                                            {{ $stok->setting_name}} - {{ $stok->warna }} :
                                            <span class="fw-bold">{{ $stok->qty_stok }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <small class="text-muted">Belum ada stok</small>
                        @endif

                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('shop.show', $product->slug) }}" 
                            class="btn btn-sm text-white flex-fill" style="background-color: coral">
                                <i class="fa fa-cart-plus"></i> Beli
                            </a>
                            <a href="#" class="btn btn-sm btn-outline-success flex-fill">
                                <i class="fa fa-gift"></i> Sample Gratis
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Tidak ada produk ditemukan.</p>
        @endforelse
    </div>

</div>

{{-- Hover effect styling --}}
<style>
    .hover-shadow:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,0.15) !important;
        transform: translateY(-3px);
    }
    .transition {
        transition: all 0.2s ease-in-out;
    }
</style>
@endsection
