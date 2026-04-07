@extends('layouts.app')
@section('title', 'Branch Settings')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="fw-700" style="font-size: 22px;">Settings: {{ $branch->name }}</h2>
        <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Configure POS preferences for this branch</p>
    </div>
    <a href="{{ route('branches.index') }}" class="btn-secondary"><i class="bi bi-arrow-left"></i> Back to Branches</a>
</div>

<form method="POST" action="{{ route('branches.settings.update', $branch) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="grid grid-2 gap-4">
        <!-- Receipt Settings -->
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="bi bi-receipt" style="color: var(--primary);"></i> Receipt Settings</span></div>
            <div class="card-body">
                <div class="form-group mb-4">
                    <label class="form-label">Shop Logo (on receipt)</label>
                    @if(isset($settings['shop_logo']))
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $settings['shop_logo']->value) }}" style="max-height: 80px; border-radius: 8px; border: 1px solid var(--border);">
                        </div>
                    @endif
                    <input type="file" name="shop_logo" class="form-control" style="padding: 6px;">
                    <p class="text-muted" style="font-size: 11px; margin-top: 4px;">Recommended: Square image, PNG/JPG, max 2MB</p>
                </div>
                <div class="form-group">
                    <label class="form-label">Shop Name (on receipt)</label>
                    <input type="text" name="shop_name" class="form-control" value="{{ old('shop_name', $settings['shop_name']->value ?? $branch->name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Shop Address (on receipt)</label>
                    <textarea name="shop_address" class="form-control" rows="2">{{ old('shop_address', $settings['shop_address']->value ?? $branch->address) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Footer Message</label>
                    <textarea name="footer_message" class="form-control" rows="2">{{ old('footer_message', $settings['footer_message']->value ?? 'Thank you for shopping!') }}</textarea>
                </div>
            </div>
        </div>

        <!-- POS Configuration -->
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="bi bi-sliders" style="color: var(--success);"></i> POS Configuration</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Default Tax Rate (%)</label>
                    <input type="number" name="tax_rate" class="form-control" value="{{ old('tax_rate', $settings['tax_rate']->value ?? '0') }}" step="0.1" min="0" max="100">
                </div>
                <div class="form-group">
                    <label class="form-label">Currency</label>
                    <select name="currency" class="form-select">
                        @php $currentCurrency = old('currency', $settings['currency']->value ?? '$'); @endphp
                        @foreach(['$' => 'USD ($)', '€' => 'EUR (€)', '£' => 'GBP (£)', '¥' => 'JPY/CNY (¥)', '₹' => 'INR (₹)', 'A$' => 'AUD (A$)', 'C$' => 'CAD (C$)', 'CHF' => 'CHF', 'R$' => 'BRL (R$)', '₽' => 'RUB (₽)', 'kr' => 'SEK/NOK/DKK (kr)', '₺' => 'TRY (₺)', '₩' => 'KRW (₩)', 'Rp' => 'IDR (Rp)', '฿' => 'THB (฿)', '₫' => 'VND (₫)', '₱' => 'PHP (₱)', 'RM' => 'MYR (RM)', 'R' => 'ZAR (R)', 'LKR' => 'Sri Lankan Rupee (LKR)', 'Rs' => 'PKR/NPR/MUR (Rs)', 'KSh' => 'KES (KSh)', '₦' => 'NGN (₦)', '¢' => 'GHS (¢)', 'د.إ' => 'AED (د.إ)', '﷼' => 'SAR/QAR/OMR (﷼)', '₪' => 'ILS (₪)', 'E£' => 'EGP (E£)', 'Kz' => 'AOA (Kz)', 'FCFA' => 'XAF/XOF (FCFA)'] as $symbol => $name)
                            <option value="{{ $symbol }}" {{ $currentCurrency === $symbol ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mt-4">
                    <label class="flex items-center gap-2" style="cursor: pointer;">
                        <input type="hidden" name="show_tax" value="0">
                        <input type="checkbox" name="show_tax" value="1" {{ old('show_tax', $settings['show_tax']->value ?? '1') == '1' ? 'checked' : '' }} style="width: 16px; height: 16px; accent-color: var(--primary);">
                        <span class="fw-600" style="font-size: 14px;">Show tax row on POS screen</span>
                    </label>
                </div>
            </div>
        </div>
        <div style="grid-column: 1/-1;">
            <button type="submit" class="btn-primary" style="padding: 12px 24px;"><i class="bi bi-save2-fill"></i> Update Settings</button>
        </div>
    </div>
</form>
@endsection
