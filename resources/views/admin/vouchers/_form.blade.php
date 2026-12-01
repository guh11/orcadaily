@php
    $discountType = old('discount_type', $voucher->discount_type);
    $validUntil = old('valid_until', ($voucher->valid_until ?? now()->addMonth())->format('Y-m-d\TH:i'));
@endphp

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="code">Kode Voucher <span class="text-danger">*</span></label>
        <input type="text" name="code" id="code" class="form-control text-uppercase @error('code') is-invalid @enderror"
            value="{{ old('code', $voucher->code) }}" maxlength="40" required>
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group col-md-8">
        <label for="description">Deskripsi <span class="text-danger">*</span></label>
        <input type="text" name="description" id="description" class="form-control @error('description') is-invalid @enderror"
            value="{{ old('description', $voucher->description) }}" maxlength="255" required>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="discount_type">Tipe Potongan <span class="text-danger">*</span></label>
        <select name="discount_type" id="discount_type" class="form-control @error('discount_type') is-invalid @enderror" required>
            <option value="percentage" @selected($discountType === 'percentage')>Persentase (%)</option>
            <option value="fixed" @selected($discountType === 'fixed')>Nominal (Rp)</option>
        </select>
        @error('discount_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group col-md-4">
        <label for="discount_value">Nilai Potongan <span class="text-danger">*</span></label>
        <input type="number" step="any" min="0" name="discount_value" id="discount_value"
            class="form-control @error('discount_value') is-invalid @enderror"
            value="{{ old('discount_value', $voucher->discount_value) }}" required>
        @error('discount_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group col-md-4">
        <label for="max_discount">Maksimal Potongan (Rp)</label>
        <input type="number" min="0" name="max_discount" id="max_discount"
            class="form-control @error('max_discount') is-invalid @enderror"
            value="{{ old('max_discount', $voucher->max_discount) }}">
        @error('max_discount')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <small class="form-text text-muted">Opsional, berguna untuk voucher persentase.</small>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="min_purchase">Minimal Belanja (Rp)</label>
        <input type="number" min="0" name="min_purchase" id="min_purchase"
            class="form-control @error('min_purchase') is-invalid @enderror"
            value="{{ old('min_purchase', $voucher->min_purchase ?? 0) }}">
        @error('min_purchase')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group col-md-4">
        <label for="quota">Kuota Pemakaian <span class="text-danger">*</span></label>
        <input type="number" min="1" name="quota" id="quota" class="form-control @error('quota') is-invalid @enderror"
            value="{{ old('quota', $voucher->quota) }}" required>
        @error('quota')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <small class="form-text text-muted">Sudah terpakai: {{ $voucher->used_count ?? 0 }}.</small>
    </div>

    <div class="form-group col-md-4">
        <label for="valid_until">Berlaku Hingga <span class="text-danger">*</span></label>
        <input type="datetime-local" name="valid_until" id="valid_until"
            class="form-control @error('valid_until') is-invalid @enderror" value="{{ $validUntil }}" required>
        @error('valid_until')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-group">
    <div class="custom-control custom-switch">
        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
            @checked(old('is_active', $voucher->is_active))>
        <label class="custom-control-label" for="is_active">Voucher aktif</label>
    </div>
</div>
