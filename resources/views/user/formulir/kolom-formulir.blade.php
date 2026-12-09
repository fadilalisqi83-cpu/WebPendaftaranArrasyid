{{-- Variabel: $pendaftaran (null = formulir baru), $tombol (teks tombol kirim) --}}

@push('styles')
<style>
    /* ===== CSS bersama formulir (isi & perbaiki) ===== */
    .form-wrap { width: 100%; max-width: 860px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px; }

    .back-link { display: inline-block; margin-bottom: 12px; font-size: 14px; font-weight: 600; color: var(--muted); }
    .back-link:hover { color: var(--ink); }
    .form-header h2 { font-size: 28px; font-weight: 800; color: var(--ink); }
    .form-header p { margin-top: 8px; font-size: 15px; line-height: 1.6; color: var(--muted); }
    .req { color: #C2412D; font-weight: 700; }

    /* Kotak pesan */
    .alert-error {
        margin-bottom: 24px;
        background: #FEF1EF; border: 1px solid #F6CBC5; color: #9B2C20;
        border-radius: 14px; padding: 16px 20px; font-size: 14px; line-height: 1.6;
    }
    .alert-error strong { display: block; font-size: 15px; }
    .info-box { border-radius: 14px; padding: 16px 20px; font-size: 14px; line-height: 1.6; border: 1px solid; }
    .info-box strong { display: block; font-size: 15px; }
    .info-danger  { background: #FEF1EF; border-color: #F6CBC5; color: #9B2C20; }
    .info-warning { background: var(--gold-tint); border-color: #F6DD9A; color: #6B4A00; }
    .info-fix { background: #FFF1E2; border-color: #F5C48E; color: #8A4300; }

    /* Kartu bagian */  
    .form-stack { display: flex; flex-direction: column; gap: 24px; }
    .form-card {
        background: var(--white); border: 1px solid var(--line); border-radius: 16px;
        padding: 26px; box-shadow: 0 1px 2px rgba(58, 36, 21, 0.04);
    }
    .form-card-head {
        display: flex; align-items: center; gap: 14px;
        margin-bottom: 22px; padding-bottom: 18px; border-bottom: 1px solid var(--line-soft);
    }
    .form-num {
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        width: 36px; height: 36px; border-radius: 50%;
        background: linear-gradient(135deg, var(--gold-soft), var(--gold));
        color: var(--brown); font-weight: 800;
    }
    .form-card-head h3 { font-size: 17px; font-weight: 800; color: var(--ink); }
    .form-card-head p { margin-top: 2px; font-size: 13px; color: var(--muted); }

    /* Kolom isian */
    .field-grid { display: grid; gap: 18px; }
    @media (min-width: 640px) {
        .field-grid { grid-template-columns: repeat(2, 1fr); }
        .span-2 { grid-column: span 2; }
    }
    .field > label, .label { display: block; margin-bottom: 7px; font-size: 14px; font-weight: 600; color: var(--ink); }

    .field input[type="text"], .field input[type="tel"], .field input[type="date"] {
        width: 100%; padding: 12px 14px;
        font: inherit; font-size: 15px; color: var(--text);
        background: var(--white); border: 1.5px solid var(--line); border-radius: 10px;
        transition: border-color .2s, box-shadow .2s;
    }
    .field input::placeholder { color: #B5A89C; }
    .field input:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(247, 185, 43, 0.25); }
    .field input.is-invalid { border-color: #D9644F; background: #FFF8F6; }

    .field-hint  { margin-top: 6px; font-size: 13px; line-height: 1.5; color: var(--muted); }
    .field-error { margin-top: 6px; font-size: 13px; line-height: 1.5; font-weight: 500; color: #B3382A; }

    /* Pilihan jenis kelamin */
    .pills { display: flex; gap: 12px; }
    .pill { position: relative; flex: 1; }
    .pill input { position: absolute; opacity: 0; pointer-events: none; }
    .pill span {
        display: block; text-align: center; cursor: pointer;
        padding: 12px 16px; font-size: 14px; font-weight: 600; color: var(--muted);
        background: var(--white); border: 1.5px solid var(--line); border-radius: 10px;
        transition: border-color .2s, background-color .2s;
    }
    .pill:hover span { border-color: var(--gold); }
    .pill input:checked + span { border-color: var(--brown); background: var(--gold-tint); color: var(--ink); }
    .pill input:focus-visible + span { outline: 2px solid var(--gold); outline-offset: 2px; }

    /* Unggah berkas */
    .upload-grid { display: grid; gap: 16px; }
    @media (min-width: 768px) { .upload-grid { grid-template-columns: repeat(3, 1fr); } }
    .upload { position: relative; min-width: 0; }
    .visually-hidden { position: absolute; width: 1px; height: 1px; opacity: 0; overflow: hidden; pointer-events: none; }
    .visually-hidden:focus-visible + .dropzone { outline: 2px solid var(--gold); outline-offset: 2px; }

    .dropzone {
        display: flex; flex-direction: column; align-items: center; text-align: center; gap: 4px;
        padding: 22px 14px; cursor: pointer;
        border: 2px dashed #E6D3A3; border-radius: 14px; background: var(--gold-wash);
        transition: border-color .2s, background-color .2s;
    }
    .dropzone:hover { border-color: var(--gold); background: var(--gold-tint); }
    .dropzone svg { width: 30px; height: 30px; margin-bottom: 4px; stroke: var(--brown); stroke-width: 1.8; fill: none; stroke-linecap: round; stroke-linejoin: round; }
    .dz-title { font-size: 14px; font-weight: 700; color: var(--ink); }
    .dz-hint { font-size: 13px; color: var(--muted); }
    .dz-file {
        margin-top: 8px; max-width: 100%;
        font-size: 13px; font-weight: 600; color: var(--muted);
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .dropzone.has-file { border-style: solid; border-color: #7CC79A; background: #F1FAF4; }
    .dropzone.has-file .dz-file { color: #17653B; }
    .dropzone.is-invalid { border-color: #D9644F; background: #FFF8F6; }

    /* Pernyataan + tombol kirim */
    .check { display: flex; align-items: flex-start; gap: 12px; cursor: pointer; font-size: 14px; line-height: 1.6; color: var(--text); }
    .check input { flex-shrink: 0; width: 20px; height: 20px; margin-top: 2px; accent-color: var(--brown); }
    .submit-row { display: flex; justify-content: flex-end; margin-top: 20px; }
    .submit-row .btn-primary { padding: 13px 28px; font-size: 15px; }
    .submit-row .btn-primary:disabled { opacity: .6; cursor: wait; transform: none; }
    @media (max-width: 639px) { .submit-row .btn-primary { width: 100%; text-align: center; } }
</style>
@endpush

@php $ada = !is_null($pendaftaran); @endphp

@if ($errors->any())
    <div class="alert-error" role="alert">
        <strong>Ada isian yang belum benar</strong>
        Periksa kolom yang bertanda merah di bawah. Berkas yang baru dipilih perlu dipilih ulang setelah halaman dimuat kembali.
    </div>
@endif

<div class="form-stack">

    <!-- 1. Data Ananda -->
    <section class="form-card">
        <div class="form-card-head">
            <span class="form-num">1</span>
            <div>
                <h3>Data Ananda</h3>
                <p>Sesuai Kartu Keluarga dan akta kelahiran.</p>
            </div>
        </div>

        <div class="field-grid">
            <div class="field span-2">
                <label for="nik">NIK Ananda <span class="req">*</span></label>
                <input type="text" id="nik" name="nik" value="{{ old('nik', $pendaftaran?->nik) }}" inputmode="numeric" maxlength="16" autocomplete="off" placeholder="16 digit angka" class="{{ $errors->has('nik') ? 'is-invalid' : '' }}">
                @error('nik')
                    <p class="field-error">{{ $message }}</p>
                @else
                    <p class="field-hint">NIK tertulis di Kartu Keluarga dan menjadi penanda pendaftaran Ananda.</p>
                @enderror
            </div>

            <div class="field span-2">
                <label for="nama_lengkap">Nama lengkap <span class="req">*</span></label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $pendaftaran?->nama_lengkap) }}" autocomplete="off" placeholder="Sesuai akta kelahiran" class="{{ $errors->has('nama_lengkap') ? 'is-invalid' : '' }}">
                @error('nama_lengkap') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field span-2">
                <span class="label">Jenis kelamin <span class="req">*</span></span>
                <div class="pills">
                    @foreach (['Laki-laki', 'Perempuan'] as $jk)
                        <label class="pill">
                            <input type="radio" name="jenis_kelamin" value="{{ $jk }}" {{ old('jenis_kelamin', $pendaftaran?->jenis_kelamin) === $jk ? 'checked' : '' }}>
                            <span>{{ $jk }}</span>
                        </label>
                    @endforeach
                </div>
                @error('jenis_kelamin') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="tempat_lahir">Tempat lahir <span class="req">*</span></label>
                <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $pendaftaran?->tempat_lahir) }}" autocomplete="off" placeholder="Kota/kabupaten" class="{{ $errors->has('tempat_lahir') ? 'is-invalid' : '' }}">
                @error('tempat_lahir') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="tanggal_lahir">Tanggal lahir <span class="req">*</span></label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pendaftaran?->tanggal_lahir?->format('Y-m-d')) }}" max="{{ now()->toDateString() }}" class="{{ $errors->has('tanggal_lahir') ? 'is-invalid' : '' }}">
                @error('tanggal_lahir') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    <!-- 2. Data Orang Tua -->
    <section class="form-card">
        <div class="form-card-head">
            <span class="form-num">2</span>
            <div>
                <h3>Data Orang Tua</h3>
                <p>Nomor HP dipakai panitia untuk menghubungi Ayah/Bunda.</p>
            </div>
        </div>

        <div class="field-grid">
            <div class="field">
                <label for="nama_ayah">Nama ayah <span class="req">*</span></label>
                <input type="text" id="nama_ayah" name="nama_ayah" value="{{ old('nama_ayah', $pendaftaran?->nama_ayah) }}" autocomplete="off" class="{{ $errors->has('nama_ayah') ? 'is-invalid' : '' }}">
                @error('nama_ayah') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="nama_ibu">Nama ibu <span class="req">*</span></label>
                <input type="text" id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu', $pendaftaran?->nama_ibu) }}" autocomplete="off" class="{{ $errors->has('nama_ibu') ? 'is-invalid' : '' }}">
                @error('nama_ibu') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field span-2">
                <label for="no_hp">Nomor HP aktif <span class="req">*</span></label>
                <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp', $pendaftaran?->no_hp) }}" inputmode="numeric" maxlength="15" autocomplete="off" placeholder="Contoh: 081234567890" class="{{ $errors->has('no_hp') ? 'is-invalid' : '' }}">
                @error('no_hp') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    <!-- 3. Berkas -->
    <section class="form-card">
        <div class="form-card-head">
            <span class="form-num">3</span>
            <div>
                <h3>Berkas</h3>
                <p>
                    @if ($ada)
                        Berkas yang sudah ada tetap dipakai. Pilih berkas baru hanya jika ingin menggantinya.
                    @else
                        Foto atau scan harus jelas, tidak buram, dan tidak terpotong.
                    @endif
                </p>
            </div>
        </div>

        <div class="upload-grid">
            @foreach ([
                ['berkas_kk',   'Kartu Keluarga (KK)', 'PDF atau JPG, maks 5 MB', '.pdf,.jpg,.jpeg'],
                ['berkas_akta', 'Akta kelahiran',      'PDF atau JPG, maks 5 MB', '.pdf,.jpg,.jpeg'],
                ['berkas_foto', 'Pas foto Ananda',     'JPG, maks 5 MB',          '.jpg,.jpeg'],
            ] as [$nama, $label, $hint, $accept])
                @php $sudahAda = $ada && $pendaftaran->$nama; @endphp
                <div class="upload">
                    <span class="label">{{ $label }} @unless ($sudahAda)<span class="req">*</span>@endunless</span>
                    <input type="file" id="{{ $nama }}" name="{{ $nama }}" accept="{{ $accept }}" data-max="5" class="visually-hidden">
                    <label for="{{ $nama }}" class="dropzone {{ $sudahAda ? 'has-file' : '' }} {{ $errors->has($nama) ? 'is-invalid' : '' }}">
                        <svg viewBox="0 0 24 24"><path d="M12 16V4m0 0l-4 4m4-4l4 4M4 20h16"/></svg>
                        <strong class="dz-title">{{ $sudahAda ? 'Ganti berkas' : 'Pilih berkas' }}</strong>
                        <span class="dz-hint">{{ $hint }}</span>
                        <span class="dz-file">{{ $sudahAda ? 'Berkas sudah ada' : 'Belum ada berkas' }}</span>
                    </label>
                    <p class="field-error js-warn" hidden></p>
                    @error($nama) <p class="field-error">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>
    </section>

    <!-- Pernyataan + kirim -->
    <section class="form-card">
        <label class="check">
            <input type="checkbox" name="setuju" value="1" {{ old('setuju') ? 'checked' : '' }}>
            <span>Saya menyatakan data dan berkas di atas sudah benar dan sesuai dengan dokumen asli, serta menyetujui data tersebut digunakan oleh {{ config('sekolah.nama') }} untuk keperluan penerimaan peserta didik baru.</span>
        </label>
        @error('setuju') <p class="field-error">{{ $message }}</p> @enderror

        <div class="submit-row">
            <button type="submit" class="btn-primary">{{ $tombol }}</button>
        </div>
    </section>

</div>

<script>
    // NIK & nomor HP: hanya angka
    ['nik', 'no_hp'].forEach(function (id) {
        var el = document.getElementById(id);
        el.addEventListener('input', function () { el.value = el.value.replace(/\D/g, ''); });
    });

    // Tampilkan nama berkas yang dipilih + cek ukuran sebelum dikirim
    document.querySelectorAll('input[type="file"]').forEach(function (input) {
        var zone = input.nextElementSibling;
        var name = zone.querySelector('.dz-file');
        var warn = input.closest('.upload').querySelector('.js-warn');
        var teksAwal = name.textContent;
        var awalAda = zone.classList.contains('has-file');

        function kembali() {
            name.textContent = teksAwal;
            zone.classList.toggle('has-file', awalAda);
        }

        input.addEventListener('change', function () {
            warn.hidden = true;
            var file = input.files[0];

            if (!file) { kembali(); return; }

            if (file.size > parseFloat(input.dataset.max) * 1024 * 1024) {
                input.value = '';
                kembali();
                warn.textContent = 'Ukuran berkas melebihi ' + input.dataset.max + ' MB. Pilih berkas yang lebih kecil.';
                warn.hidden = false;
                return;
            }
            name.textContent = file.name;
            zone.classList.add('has-file');
        });
    });

    // Cegah klik ganda saat mengirim
    document.getElementById('form-pendaftaran').addEventListener('submit', function () {
        var btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.textContent = 'Mengirim...';
    });
</script>