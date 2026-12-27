@extends('layouts.app')

@section('title', 'Checkout - Bakso Gala')

@section('styles')
<link rel="icon" href="{{ asset('assets/images/GALA.png') }}" type="image/png">
<style>
    :root {
        --primary: #B1935B;
        --navy: #2F3D65;
        --bg: #F4F6F9;
    }
    body { background-color: var(--bg); padding-bottom: 40px; }
    footer { display: none !important; }

    .checkout-container { max-width: 600px; margin: 0 auto; padding: 20px; }
    .checkout-header { text-align: center; margin-bottom: 25px; }
    .checkout-header h1 { font-size: 1.5rem; font-weight: 800; color: var(--navy); margin: 0; }
    .checkout-header p { color: #666; font-size: 0.9rem; }

    .alert-box { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; }
    .alert-error { background-color: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }

    .co-card {
        background: white; border-radius: 12px; padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 20px; border: 1px solid #eee;
    }
    .co-title { font-size: 1rem; font-weight: 700; color: var(--navy); margin-bottom: 15px; display: block; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; }

    .dining-tabs { display: flex; gap: 10px; margin-bottom: 20px; }
    .dining-tab {
        flex: 1; padding: 12px; text-align: center; border: 1px solid #ddd;
        border-radius: 8px; cursor: pointer; transition: 0.2s; background: white; color: #555;
    }
    .dining-tab input { display: none; }
    .dining-tab:has(input:checked) { 
        border-color: var(--primary); background: #fff8e1; color: var(--primary); font-weight: bold; 
    }
    .dining-tab i { font-size: 1.2rem; display: block; margin-bottom: 5px; }

    .payment-option {
        display: flex; align-items: center; padding: 15px; border: 1px solid #ddd;
        border-radius: 10px; margin-bottom: 10px; cursor: pointer; transition: 0.2s;
    }
    .payment-option.active { border-color: var(--primary); background-color: #fff8e1; }
    .payment-option input { margin-right: 15px; accent-color: var(--primary); transform: scale(1.2); }
    .pay-icon { font-size: 1.5rem; margin-right: 15px; color: var(--navy); width: 30px; text-align: center;}
    .pay-info h4 { margin: 0; font-size: 0.95rem; font-weight: 700; color: #333; }
    .pay-info p { margin: 0; font-size: 0.8rem; color: #777; }

    .form-group { margin-bottom: 15px; }
    .form-label { font-weight: 600; font-size: 0.85rem; color: #444; margin-bottom: 5px; display: block; }
    .form-input {
        width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;
        font-size: 0.95rem; outline: none; transition: 0.2s;
    }
    .form-input:focus { border-color: var(--primary); }

    #dineInFields { display: none; animation: fadeIn 0.3s; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }

    .summary-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.9rem; color: #555; }
    .co-total { border-top: 1px dashed #ddd; padding-top: 12px; margin-top: 12px; font-weight: 800; font-size: 1.1rem; color: var(--primary); }

    .btn-confirm {
        width: 100%; background: var(--primary); color: white; border: none;
        padding: 15px; border-radius: 10px; font-weight: 700; font-size: 1rem;
        cursor: pointer; transition: 0.2s;
    }
    .btn-confirm:hover { background: #967d4d; }
    
    .voucher-row { display: flex; gap: 10px; }
    .voucher-row .form-input { flex: 1; text-transform: uppercase; font-weight: 700; letter-spacing: 1px; }
    .btn-voucher {
        background: var(--navy); color: white; border: none; padding: 0 18px;
        border-radius: 8px; font-weight: 700; font-size: 0.9rem; cursor: pointer; transition: 0.2s;
        white-space: nowrap;
    }
    .btn-voucher:hover { background: #232e4d; }
    .btn-voucher:disabled { opacity: 0.6; cursor: not-allowed; }
    .btn-voucher-remove {
        background: #ffebee; color: #c62828; border: 1px solid #ef9a9a;
        padding: 0 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;
    }
    .voucher-msg { margin-top: 8px; font-size: 0.82rem; font-weight: 600; display: none; }
    .voucher-msg.success { color: #2e7d32; display: block; }
    .voucher-msg.error { color: #c62828; display: block; }
</style>
@endsection

@section('content')
<div class="checkout-container">

    <div class="checkout-header">
        <h1>Checkout Pesanan</h1>
        <p>Lengkapi data untuk memproses pesanan</p>
    </div>

    @if(session('error'))
        <div class="alert-box alert-error">
            <strong>Gagal:</strong> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-box alert-error">
            <strong>Mohon periksa kembali:</strong>
            <ul style="margin: 5px 0 0 15px; padding:0;">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
        @csrf
        
        @php
            $sessDining = session('dining_option', 'dine_in'); 
            $sessTable  = session('table_number');
            $sessArea   = session('table_area'); 
        @endphp

        <input type="hidden" id="rawSubtotal" value="{{ $grandTotal }}">
        <input type="hidden" id="packagingFeeVal" value="{{ $totalPackagingFee }}">
        <input type="hidden" name="grand_total" id="inputGrandTotal" value=""> 
        <input type="hidden" name="voucher_code" id="appliedVoucherCode" value="{{ old('voucher_code', '') }}">
        <input type="hidden" name="payment_method" value="midtrans">

        {{-- 1. DATA PEMESAN --}}
        <div class="co-card">
            <span class="co-title">Informasi Pemesan</span>
            <div class="form-group">
                <label class="form-label">Nama Lengkap <span style="color:red">*</span></label>
                <input type="text" name="customer_name" class="form-input" value="{{ Auth::check() ? Auth::user()->name : '' }}" required placeholder="Contoh: Budi Santoso">
            </div>
            <div class="form-group">
                <label class="form-label">Nomor WhatsApp <span style="color:red">*</span></label>
                
                {{-- INPUT KHUSUS NOMOR WA --}}
                <input type="tel" 
                       name="customer_phone" 
                       class="form-input" 
                       value="{{ Auth::check() ? Auth::user()->phone_number : old('customer_phone') }}" 
                       required 
                       placeholder="08xxxxxxxxxx"
                       minlength="10" 
                       maxlength="13"
                       pattern="^08[0-9]{8,11}$"
                       oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                       title="Harus diawali 08 dan berisi 10-13 angka">
                <small style="color: #888; font-size: 0.75rem;">Wajib diisi untuk konfirmasi pesanan.</small>
            </div>
        </div>

        {{-- 2. TIPE PESANAN --}}
        <div class="co-card">
            <span class="co-title">Tipe Pesanan</span>
            <div class="dining-tabs">
                <label class="dining-tab" onclick="setDining('dine_in')">
                    <input type="radio" name="dining_option" value="dine_in" {{ $sessDining == 'dine_in' ? 'checked' : '' }}>
                    <i class="fas fa-chair"></i> Dine In
                </label>
                <label class="dining-tab" onclick="setDining('take_away')">
                    <input type="radio" name="dining_option" value="take_away" {{ $sessDining == 'take_away' ? 'checked' : '' }}>
                    <i class="fas fa-shopping-bag"></i> Take Away
                </label>
            </div>

            <div id="dineInFields">
                <div class="form-group">
                    <label class="form-label">Lokasi Duduk <span style="color:red">*</span></label>
                    <select name="dining_area" id="areaInput" class="form-input">
                        <option value="" disabled {{ !$sessArea ? 'selected' : '' }}>-- Pilih Lokasi --</option>
                        <option value="Lantai 2 Gym" {{ $sessArea == 'Lantai 2 Gym' ? 'selected' : '' }}>Lantai 2 Gym</option>
                        <option value="Indoor More" {{ $sessArea == 'Indoor More' ? 'selected' : '' }}>Indoor More</option>
                        <option value="Depan Utama" {{ $sessArea == 'Depan Utama' ? 'selected' : '' }}>Depan Utama</option>
                        <option value="Photobooth" {{ ($sessArea == 'Photobooth' || $sessArea == 'Area Photobooth') ? 'selected' : '' }}>Area Photobooth</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor Meja <span style="color:red">*</span></label>
                    <input type="number" name="table_number" id="tableInput" class="form-input" value="{{ $sessTable }}" placeholder="Contoh: 12">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Catatan Pesanan (Opsional)</label>
                <textarea name="order_notes" class="form-input" rows="2" placeholder="Cth: Jangan pakai bawang...">{{ $compiledNotes ?? '' }}</textarea>
            </div>
        </div>

        {{-- 3. METODE PEMBAYARAN --}}
        <div class="co-card">
            <span class="co-title">Metode Pembayaran</span>
            <label class="payment-option active" style="cursor: default;">
                <div class="pay-icon"><i class="fas fa-qrcode"></i></div>
                <div class="pay-info">
                    <h4>QRIS / E-Wallet</h4>
                    <p>Gopay, ShopeePay, Dana, OVO, dll.</p>
                </div>
                <div style="margin-left: auto; font-size: 1.2rem; color: var(--primary);">
                    <i class="fas fa-check-circle"></i>
                </div>
            </label>
        </div>

        {{-- 4. VOUCHER / KODE PROMO (BISA TANPA LOGIN) --}}
        <div class="co-card">
            <span class="co-title"><i class="fas fa-ticket-alt" style="color: var(--primary); margin-right: 6px;"></i> Kode Promo / Voucher</span>
            <div class="voucher-row">
                <input type="text" id="voucherInput" class="form-input" value="{{ old('voucher_code', '') }}" placeholder="Masukkan kode voucher (opsional)">
                <button type="button" class="btn-voucher" id="btnApplyVoucher" onclick="applyVoucher()">Pakai</button>
                <button type="button" class="btn-voucher-remove" id="btnRemoveVoucher" onclick="removeVoucher()" style="display:none;">Hapus</button>
            </div>
            <div id="voucherMsg" class="voucher-msg"></div>
            <small style="color: #888; font-size: 0.75rem; display:block; margin-top:6px;">Bisa langsung dipakai tanpa perlu login.</small>
        </div>

        {{-- 5. TOTAL & TOMBOL --}}
        <div class="co-card" style="border: 1px solid var(--primary); background: #fffdf5;">
            <div class="summary-row">
                <span>Subtotal</span>
                <strong><span id="displaySubtotal">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span></strong>
            </div>

            <div class="summary-row" id="packagingRow" style="color: #d32f2f; display: none;">
                <span>Biaya Kemasan (Take Away)</span>
                <strong>+ <span id="displayPackaging">Rp 0</span></strong>
            </div>

            <div class="summary-row" id="discountRow" style="color: #2e7d32; display: none;">
                <span>Diskon Voucher <span id="displayVoucherLabel"></span></span>
                <strong>- <span id="displayDiscount">Rp 0</span></strong>
            </div>

            <div class="summary-row">
                <span>Biaya Aplikasi (0.7%)</span>
                <strong><span id="displayAppFee">Rp 0</span></strong>
            </div>
            <div class="summary-row co-total">
                <span>Total Bayar</span>
                <span><span id="displayTotal">Rp 0</span></span>
            </div>
            
            <button type="submit" class="btn-confirm">
                Bayar Sekarang <i class="fas fa-arrow-right"></i>
            </button>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
    const formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    });

    let currentDiscount = 0;
    let currentDiningType = 'dine_in';

    function recalculateTotals() {
        const packagingRow = document.getElementById('packagingRow');
        const discountRow = document.getElementById('discountRow');
        let rawSubtotal = parseFloat(document.getElementById('rawSubtotal').value);
        let packagingFee = parseFloat(document.getElementById('packagingFeeVal').value);
        let currentSubtotal = rawSubtotal;

        if (currentDiningType === 'take_away' && packagingFee > 0) {
            packagingRow.style.display = 'flex';
            document.getElementById('displayPackaging').innerText = formatter.format(packagingFee);
            currentSubtotal = rawSubtotal + packagingFee;
        } else {
            packagingRow.style.display = 'none';
        }

        let appliedDiscount = Math.min(currentDiscount, currentSubtotal);
        if (appliedDiscount > 0) {
            discountRow.style.display = 'flex';
            document.getElementById('displayDiscount').innerText = formatter.format(appliedDiscount);
        } else {
            discountRow.style.display = 'none';
        }

        let discountedSubtotal = Math.max(0, currentSubtotal - appliedDiscount);
        let appFee = Math.ceil(discountedSubtotal * 0.007);
        let finalTotal = Math.ceil(discountedSubtotal + appFee);

        document.getElementById('displayAppFee').innerText = formatter.format(appFee);
        document.getElementById('displayTotal').innerText = formatter.format(finalTotal);
        document.getElementById('inputGrandTotal').value = finalTotal;
    }

    function setDining(type) {
        currentDiningType = type;
        const dineInBox = document.getElementById('dineInFields');
        const areaInput = document.getElementById('areaInput');
        const tableInput = document.getElementById('tableInput');

        if (type === 'dine_in') {
            dineInBox.style.display = 'block';
            areaInput.setAttribute('required', 'required');
            tableInput.setAttribute('required', 'required');
        } else {
            dineInBox.style.display = 'none';
            areaInput.removeAttribute('required');
            tableInput.removeAttribute('required');
        }

        recalculateTotals();

        // Jika sudah ada voucher terpasang, validasi ulang terhadap subtotal terbaru
        const appliedCode = document.getElementById('appliedVoucherCode').value;
        if (appliedCode) {
            applyVoucher(true);
        }
    }

    function setVoucherMessage(text, isSuccess) {
        const msgEl = document.getElementById('voucherMsg');
        msgEl.className = 'voucher-msg ' + (isSuccess ? 'success' : 'error');
        msgEl.innerText = text;
    }

    function applyVoucher(isSilent = false) {
        const input = document.getElementById('voucherInput');
        const code = input.value.trim().toUpperCase();
        const btn = document.getElementById('btnApplyVoucher');
        const btnRemove = document.getElementById('btnRemoveVoucher');
        const appliedCodeInput = document.getElementById('appliedVoucherCode');

        if (!code) {
            setVoucherMessage('Masukkan kode voucher terlebih dahulu.', false);
            return;
        }

        btn.disabled = true;
        btn.innerText = 'Cek...';

        fetch("{{ route('checkout.applyVoucher') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                voucher_code: code,
                dining_option: currentDiningType
            })
        })
        .then(async (res) => {
            const data = await res.json();
            return { ok: res.ok, data };
        })
        .then(({ ok, data }) => {
            if (ok && data.valid) {
                currentDiscount = parseFloat(data.discount) || 0;
                appliedCodeInput.value = data.code;
                input.value = data.code;
                input.readOnly = true;
                document.getElementById('displayVoucherLabel').innerText = '(' + data.code + ')';
                btn.style.display = 'none';
                btnRemove.style.display = 'inline-block';
                setVoucherMessage(data.message + ' Hemat ' + formatter.format(currentDiscount), true);
            } else {
                currentDiscount = 0;
                appliedCodeInput.value = '';
                input.readOnly = false;
                btn.style.display = 'inline-block';
                btnRemove.style.display = 'none';
                if (!isSilent || data.message) {
                    setVoucherMessage(data.message || 'Voucher tidak valid.', false);
                }
            }
            recalculateTotals();
        })
        .catch(() => {
            setVoucherMessage('Gagal memeriksa voucher. Coba lagi.', false);
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerText = 'Pakai';
        });
    }

    function removeVoucher() {
        const input = document.getElementById('voucherInput');
        document.getElementById('appliedVoucherCode').value = '';
        currentDiscount = 0;
        input.value = '';
        input.readOnly = false;
        document.getElementById('displayVoucherLabel').innerText = '';
        document.getElementById('btnApplyVoucher').style.display = 'inline-block';
        document.getElementById('btnRemoveVoucher').style.display = 'none';
        const msgEl = document.getElementById('voucherMsg');
        msgEl.className = 'voucher-msg';
        msgEl.innerText = '';
        recalculateTotals();
    }

    document.addEventListener("DOMContentLoaded", function() {
        const selectedOption = document.querySelector('input[name="dining_option"]:checked').value;
        setDining(selectedOption);
    });
</script>
@endpush