@extends('layouts.admin')

@section('title', 'Edit Denda')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Denda</h1>
            <a href="{{ route('admin.fines.index') }}" class="btn btn-secondary shadow-sm text-nowrap">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-dark">Form Edit Denda</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.fines.update', $fine) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- 1. Pilih Penyewaan --}}
                    <div class="mb-3">
                        <label for="order_id" class="form-label fw-bold">Pilih Penyewaan <span class="text-danger">*</span></label>
                        <select class="form-select @error('order_id') is-invalid @enderror" id="order_id" name="order_id" required>
                            <option value="">-- Pilih Penyewaan --</option>
                            @foreach ($orders as $order)
                                <option value="{{ $order->id }}" data-total-price="{{ $order->total_price }}" {{ old('order_id', $fine->order_id) == $order->id ? 'selected' : '' }}>
                                    #ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }} — {{ $order->user->name ?? 'N/A' }} — {{ $order->car->name ?? 'N/A' }} — Selesai: {{ $order->end_date ? $order->end_date->format('d M Y, H:i') : '-' }} (Rp {{ number_format($order->total_price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('order_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Hanya menampilkan transaksi penyewaan yang telah berstatus Selesai.</div>
                    </div>

                    <div class="row">
                        {{-- 2. Jenis / Kategori Denda --}}
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label fw-bold">Jenis / Kategori Denda <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="keterlambatan" {{ old('type', $fine->type ?? 'keterlambatan') == 'keterlambatan' ? 'selected' : '' }}>Keterlambatan (Overtime)</option>
                                <option value="kerusakan" {{ old('type', $fine->type) == 'kerusakan' ? 'selected' : '' }}>Kerusakan Kendaraan</option>
                                <option value="kebersihan" {{ old('type', $fine->type) == 'kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                                <option value="kelengkapan" {{ old('type', $fine->type) == 'kelengkapan' ? 'selected' : '' }}>Kelengkapan Mobil</option>
                            </select>
                            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- 3. Jam Keterlambatan (Kondisional) --}}
                        <div class="col-md-6 mb-3" id="delay_hours_container">
                            <label for="delay_hours" class="form-label fw-bold">Jam Keterlambatan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control @error('delay_hours') is-invalid @enderror" id="delay_hours" name="delay_hours" value="{{ old('delay_hours', $fine->delay_hours) }}" min="1" placeholder="Contoh: 2">
                                <span class="input-group-text">Jam</span>
                                @error('delay_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-text">Berisi jumlah jam keterlambatan penyewaan.</div>
                        </div>
                    </div>

                    {{-- 4. Nominal Denda (Rp) --}}
                    <div class="mb-3">
                        <label for="amount" class="form-label fw-bold">Nominal Denda (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold">Rp</span>
                            <input type="number" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount', (int)$fine->amount) }}" min="0" step="1000" placeholder="0" required>
                            @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-text">Denda keterlambatan dihitung otomatis sebesar 10% dari total sewa per jam.</div>
                    </div>

                    {{-- 5. Catatan / Deskripsi Denda --}}
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Catatan / Deskripsi Denda <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Detail penyebab denda (contoh: Baret halus di pintu kiri sepanjang 10 cm)" required>{{ old('description', $fine->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        {{-- 6. Unggah foto bukti denda --}}
                        <div class="col-md-6 mb-3" id="proof_image_container">
                            <label for="proof_image" class="form-label fw-bold">Upload Bukti (Foto) @if(!$fine->proof_image)<span class="text-danger">*</span>@endif</label>
                            <input type="file" class="form-control @error('proof_image') is-invalid @enderror" id="proof_image" name="proof_image" accept="image/jpeg,image/png,image/webp" onchange="previewImage(this)" @required(!$fine->proof_image && old('type', $fine->type) !== 'keterlambatan')>
                            @error('proof_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">{{ $fine->proof_image ? 'Kosongkan jika tetap menggunakan foto bukti yang tersimpan.' : 'Foto bukti belum tersedia. Wajib diunggah untuk denda kerusakan, kebersihan, atau kelengkapan.' }} Format: JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</div>
                            
                            <div class="mt-2" id="preview_container">
                                <p class="mb-1 text-muted small" id="preview_title">{{ $fine->proof_image ? 'Foto Bukti Saat Ini / Preview:' : 'Preview Foto Bukti:' }}</p>
                                <img id="image_preview" src="{{ $fine->proof_image_url ?? '#' }}" alt="Preview" class="img-thumbnail rounded {{ $fine->proof_image ? '' : 'd-none' }}" style="max-height: 160px; object-fit: cover;">
                            </div>
                        </div>

                        {{-- 7. Status Pembayaran --}}
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-bold">Status Pembayaran Denda <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="unpaid" {{ old('status', $fine->status) == 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                                <option value="payment_uploaded" {{ old('status', $fine->status) == 'payment_uploaded' ? 'selected' : '' }}>Menunggu Verifikasi Pembayaran</option>
                                <option value="payment_rejected" {{ old('status', $fine->status) == 'payment_rejected' ? 'selected' : '' }}>Bukti Pembayaran Ditolak</option>
                                <option value="paid" {{ old('status', $fine->status) == 'paid' ? 'selected' : '' }}>Lunas</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4 fw-bold">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const orderSelect = document.getElementById('order_id');
        const amountInput = document.getElementById('amount');
        const typeSelect = document.getElementById('type');
        const delayHoursContainer = document.getElementById('delay_hours_container');
        const delayHoursInput = document.getElementById('delay_hours');
        const proofImageContainer = document.getElementById('proof_image_container');
        const proofImageInput = document.getElementById('proof_image');
        const hasExistingProof = @json((bool) $fine->proof_image);

        function toggleFields() {
            proofImageInput.required = typeSelect.value !== 'keterlambatan' && !hasExistingProof;
            proofImageInput.disabled = typeSelect.value === 'keterlambatan';
            amountInput.readOnly = typeSelect.value === 'keterlambatan';
            if (typeSelect.value === 'keterlambatan') {
                delayHoursContainer.style.display = 'block';
                delayHoursInput.setAttribute('required', 'required');
                proofImageContainer.style.display = 'none';
            } else {
                delayHoursContainer.style.display = 'none';
                delayHoursInput.removeAttribute('required');
                proofImageContainer.style.display = 'block';
            }
        }

        function calculateOvertimeAmount() {
            if (typeSelect.value === 'keterlambatan') {
                const totalPrice = parseFloat(orderSelect.options[orderSelect.selectedIndex]?.getAttribute('data-total-price')) || 0;
                const hours = parseFloat(delayHoursInput.value) || 0;
                amountInput.value = Math.round(hours * 0.10 * totalPrice);
            }
        }

        typeSelect.addEventListener('change', function() {
            toggleFields();
            calculateOvertimeAmount();
        });
        orderSelect.addEventListener('change', calculateOvertimeAmount);
        delayHoursInput.addEventListener('input', calculateOvertimeAmount);
        toggleFields();
        calculateOvertimeAmount();
    });

    function previewImage(input) {
        const preview = document.getElementById('image_preview');
        const previewTitle = document.getElementById('preview_title');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                previewTitle.innerText = 'Preview Foto Baru:';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
