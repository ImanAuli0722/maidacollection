@extends('layouts.app')
@section('title', $product->name)
@section('content')

<div class="container my-5">
    <div class="row g-4">
        <!-- Left: Product Image & Thumbnails -->
        <div class="col-md-5">
            <div class="border rounded-4 shadow-sm p-3 text-center bg-white">
                <img src="{{ productImage($product->image) }}" id="current-image" class="img-fluid rounded-3" style="max-height: 400px; object-fit: cover;">
            </div>
            <div class="d-flex flex-wrap gap-2 mt-3">
                @foreach ($product->tags as $tag)
                    <div class="thumbnail-box text-center" style="width: 90px;">
                        <p class="small mb-0 fw-bold">{{ $tag->name }}</p>
                        <img src="{{ productImage($tag->pivot->image) }}"
                             class="img-thumbnail image-thumbnail"
                             style="cursor:pointer; border-radius: 8px;"
                             data-tag-id="{{ $tag->pivot->id }}">
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Right: Product Details -->
        <div class="col-md-7">
            <h2 class="fw-bold">{{ $product->name }}</h2>
            <span class="badge bg-success mb-2" style="font-size: 1em">{{ $stockLevel }}</span>
            <p class="text-muted">{{ $product->details }}</p>
            <h3 class="fw-bold text-primary">{{ format_rp($product->price) }} <small class="text-muted">/ kg</small></h3>
            <div class="mb-4">{!! $product->description !!}</div>

            @if ($product->quantity > 0)
                <h4 class="fw-bold mt-4 mb-3">📦 Data Roll</h4>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle" id="roll-table">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 80px;">Tandai</th>
                                <th>Roll Ke</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody id="roll-table-body">
                            <tr>
                                <td colspan="4" class="text-center text-muted">Pilih gambar untuk melihat data roll</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <form action="{{ route('cart.store') }}" method="POST" id="add-to-cart-form" class="mt-4">
                    @csrf
                    <input type="hidden" name="id" value="{{ $product->id }}">
                    <input type="hidden" name="name" value="{{ $product->name }}">
                    <input type="hidden" name="price" value="{{ $product->price }}">
                    <input type="hidden" name="productTagId" id="productTagId">
                    <input type="hidden" name="roll_ids" id="roll_ids">
                    <input type="hidden" name="roll_qty" id="roll_qty">
                    <input type="hidden" name="totalQty" id="totalQty">
                     <input type="hidden" name="totalHarga" id="totalHarga">
                      <input type="hidden" name="totalQtyAll" id="totalQtyAll">

                    <button type="submit" class="btn btn-lg btn-primary px-5 rounded-pill shadow-sm">
                        <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

@include('partials.might-like')
@endsection

@section('scripts')
<script>
$(document).ready(function () {
    // Klik thumbnail ganti gambar
    $('.image-thumbnail').on('click', function(e) {
        $('.image-thumbnail').removeClass('border-primary shadow');
        $(this).addClass('border-primary shadow');

        if($(this).attr('src') != $('#current-image').attr('src')) {
            $('#current-image').fadeOut(200, function() {
                $(this).attr('src', $(e.currentTarget).attr('src')).fadeIn(300);
            });
        }

        // Ambil data roll
        let productTagId = $(this).data('tag-id');
        let tbody = $('#roll-table-body');
        tbody.html('<tr><td colspan="4" class="text-center text-muted">Loading...</td></tr>');

        if (productTagId) {
            $.get('/shop/' + productTagId + '/rolls', function(res) {
                tbody.empty();
                if (res.status === 'ok') {
                    let price = {{ $product->price }};
                    res.data.forEach(function(roll) {
                        let qty = parseFloat(roll.qty);
                        let total = qty * price;
                        tbody.append(`
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" ${roll.st_keluar ? 'checked' : ''} 
                                        data-roll-product_tag_id="${productTagId}" 
                                        data-roll-id="${roll.id}" 
                                        data-qty="${qty}"
                                        data-total="${total}"
                                        class="form-check-input st-keluar-checkbox">
                                </td>
                                <td>${roll.roll_ke}</td>
                                <td class="text-end">${qty.toLocaleString('id-ID')}</td>
                                <td class="text-end">${format_rupiah(total)}</td>
                            </tr>
                        `);
                    });

                    tbody.append(`
                        <tr class="table-info fw-bold">
                            <td></td>
                            <td class="text-end">Total Qty</td>
                            <td id="jumlah-qty" class="text-end">0</td>
                            <td></td>
                        </tr>
                        <tr class="table-success fw-bold fs-5">
                            <td colspan="3" class="text-end">Total Rp</td>
                            <td id="grand-total" class="text-end">0</td>
                        </tr>
                    `);

                    hitungTotal();
                    $(document).on('change', '.st-keluar-checkbox', hitungTotal);

                } else {
                    tbody.append(`<tr><td colspan="4" class="text-center">${res.message}</td></tr>`);
                }
            });
        }
    });

    // Submit form add to cart
    $('#add-to-cart-form').on('submit', function() {
        let selectedRoll = [];
        let selectedQty = [];
        let totalHarga = 0;
         let totalQty = 0;
        let productTagId =[];
        let totalQtyAll =[];

         totalQtyAll += parseFloat($(this).data('qty')) || 0;

        $('.st-keluar-checkbox:checked').each(function() {
            selectedRoll.push($(this).data('roll-id'));
            selectedQty.push($(this).data('qty'));
            productTagId.push($(this).data('roll-product_tag_id'));
            totalHarga += parseFloat($(this).data('total')) || 0;
             totalQty += parseFloat($(this).data('qty')) || 0;
        });


         $('#productTagId').val(productTagId[0] || '');
        $('#roll_ids').val(JSON.stringify(selectedRoll));
        $('#roll_qty').val(JSON.stringify(selectedQty));
        $('#totalHarga').val(totalHarga);
        $('#totalQty').val(totalQty);
        $('#totalQtyAll').val(totalQtyAll);
    });

    // Hitung total qty dan harga
    function hitungTotal() {
        let totalRoll = 0, totalQty = 0, totalHarga = 0;
        $('.st-keluar-checkbox:checked').each(function() {
            totalRoll += 1;
            totalQty += parseFloat($(this).data('qty'));
            totalHarga += parseFloat($(this).data('total'));
        });
        $('#jumlah-qty').text(`${totalRoll} roll (${totalQty.toLocaleString('id-ID')} Kg)`);
        $('#grand-total').text(format_rupiah(totalHarga));
    }

    function format_rupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID', { maximumFractionDigits: 0 });
    }
});
</script>
@endsection
