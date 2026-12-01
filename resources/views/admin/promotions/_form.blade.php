@php
    $startValue = old('start_date', ($promotion->start_date ?? now())->format('Y-m-d\TH:i'));
    $endValue = old('end_date', ($promotion->end_date ?? now()->addDay())->format('Y-m-d\TH:i'));
    $type = old('type', $promotion->type);
    $discountType = old('discount_type', $promotion->discount_type);
@endphp

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="product_id">Produk <span class="text-danger">*</span></label>
        <select name="product_id" id="product_id" class="form-control @error('product_id') is-invalid @enderror" required>
            <option value="">-- Pilih produk dari katalog --</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" @selected((int) old('product_id', $promotion->product_id) === $product->id)>
                    {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }} (stok {{ $product->stock }})
                </option>
            @endforeach
        </select>
        @error('product_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group col-md-6">
        <label for="title">Judul Promo <span class="text-danger">*</span></label>
        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $promotion->title) }}" maxlength="255" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="type">Jenis Promo <span class="text-danger">*</span></label>
        <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
            @foreach (\App\Models\Promotion::TYPES as $value => $label)
                <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group col-md-4">
        <label for="discount_type">Tipe Diskon <span class="text-danger">*</span></label>
        <select name="discount_type" id="discount_type" class="form-control @error('discount_type') is-invalid @enderror" required>
            <option value="percentage" @selected($discountType === 'percentage')>Persentase (%)</option>
            <option value="fixed" @selected($discountType === 'fixed')>Nominal (Rp)</option>
        </select>
        @error('discount_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group col-md-4">
        <label for="discount_value">Nilai Diskon <span class="text-danger">*</span></label>
        <input type="number" step="any" min="0" name="discount_value" id="discount_value"
            class="form-control @error('discount_value') is-invalid @enderror"
            value="{{ old('discount_value', $promotion->discount_value) }}" required>
        @error('discount_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4" id="flashStockGroup">
        <label for="flash_stock">Kuota Stok Flash Sale <span class="text-danger">*</span></label>
        <input type="number" min="1" name="flash_stock" id="flash_stock"
            class="form-control @error('flash_stock') is-invalid @enderror"
            value="{{ old('flash_stock', $promotion->flash_stock) }}">
        @error('flash_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <small class="form-text text-muted">Khusus Flash Sale. Terjual saat ini: {{ $promotion->sold_count ?? 0 }}.</small>
    </div>

    <div class="form-group col-md-4">
        <label for="start_date">Mulai <span class="text-danger">*</span></label>
        <input type="datetime-local" name="start_date" id="start_date"
            class="form-control @error('start_date') is-invalid @enderror" value="{{ $startValue }}" required>
        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group col-md-4">
        <label for="end_date">Berakhir <span class="text-danger">*</span></label>
        <input type="datetime-local" name="end_date" id="end_date"
            class="form-control @error('end_date') is-invalid @enderror" value="{{ $endValue }}" required>
        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-group">
    <div class="custom-control custom-switch">
        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
            @checked(old('is_active', $promotion->is_active))>
        <label class="custom-control-label" for="is_active">Promo aktif</label>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        var type = document.getElementById('type');
        var group = document.getElementById('flashStockGroup');
        var stock = document.getElementById('flash_stock');

        function sync() {
            var isFlash = type.value === 'flash_sale';
            group.style.display = isFlash ? '' : 'none';
            stock.required = isFlash;
        }

        type.addEventListener('change', sync);
        sync();
    })();
</script>
@endpush
