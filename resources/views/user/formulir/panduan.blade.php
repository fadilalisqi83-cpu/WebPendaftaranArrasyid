@extends('layouts.layoutuser')

@section('title', 'Panduan Formulir')
@section('page_title', 'Formulir')

@push('styles')
<style>
    /* ===== Khusus halaman panduan ===== */
    .guide-header h2 { font-size: 28px; font-weight: 800; color: var(--ink); }
    .guide-header p { margin-top: 8px; font-size: 16px; line-height: 1.6; color: var(--muted); max-width: 640px; }

    .section-title {
        display: flex; align-items: center; gap: 16px;
        font-size: 18px; font-weight: 700; color: var(--ink);
    }
    .section-title::after { content: ""; flex: 1; height: 1px; background: var(--line); }

    /* Langkah-langkah */
    .guide-steps { display: grid; gap: 16px; }
    @media (min-width: 640px)  { .guide-steps { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1100px) { .guide-steps { grid-template-columns: repeat(4, 1fr); gap: 20px; } }

    .guide-step {
        position: relative;
        background: var(--white); border: 1px solid var(--line); border-radius: 14px;
        padding: 22px; box-shadow: 0 1px 2px rgba(58, 36, 21, 0.04);
    }
    @media (min-width: 1100px) {
        .guide-step:not(:last-child)::after {   /* garis penghubung antar kartu */
            content: ""; position: absolute; top: 38px; right: -20px;
            width: 20px; height: 2px; background: var(--gold);
        }
    }
    .guide-number {
        display: flex; align-items: center; justify-content: center;
        width: 34px; height: 34px; border-radius: 50%;
        background: linear-gradient(135deg, var(--gold-soft), var(--gold));
        color: var(--brown); font-weight: 800; font-size: 15px;
        margin-bottom: 14px;
    }
    .guide-step h4 { font-size: 16px; font-weight: 700; color: var(--ink); margin-bottom: 6px; }
    .guide-step p { font-size: 14px; line-height: 1.6; color: var(--muted); }

    /* Kotak perhatian */
    .attention {
        background: var(--gold-tint);
        border: 1px solid #F6DD9A; border-left: 5px solid var(--gold);
        border-radius: 14px; padding: 24px;
    }
    .attention-head { display: flex; align-items: center; gap: 12px; }
    .attention-icon {
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        width: 36px; height: 36px; border-radius: 50%;
        background: var(--gold); color: var(--brown);
    }
    .attention-icon svg { width: 20px; height: 20px; stroke: currentColor; stroke-width: 2; fill: none; stroke-linecap: round; stroke-linejoin: round; }
    .attention-head h3 { font-size: 18px; font-weight: 800; color: var(--ink); }

    .attention-list { display: grid; gap: 14px; margin-top: 20px; }
    @media (min-width: 768px) { .attention-list { grid-template-columns: repeat(2, 1fr); gap: 16px 24px; } }
    .attention-list li { display: flex; gap: 12px; }
    .attention-list .tick {
        flex-shrink: 0; width: 22px; height: 22px; margin-top: 1px;
        border-radius: 50%; background: var(--brown); color: var(--white);
        display: flex; align-items: center; justify-content: center;
    }
    .attention-list .tick svg { width: 13px; height: 13px; stroke: currentColor; stroke-width: 3; fill: none; stroke-linecap: round; stroke-linejoin: round; }
    .attention-list strong { display: block; font-size: 15px; color: var(--ink); }
    .attention-list span { display: block; margin-top: 2px; font-size: 14px; line-height: 1.55; color: #5A4636; }

    /* Berkas */
    .docs { display: grid; gap: 16px; }
    @media (min-width: 640px) { .docs { grid-template-columns: repeat(3, 1fr); } }
    .doc-card {
        display: flex; align-items: center; gap: 14px;
        background: var(--white); border: 1px solid var(--line); border-radius: 14px;
        padding: 18px 20px; box-shadow: 0 1px 2px rgba(58, 36, 21, 0.04);
    }
    .doc-icon {
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        width: 44px; height: 44px; border-radius: 12px;
        background: var(--gold-tint); color: var(--brown);
    }
    .doc-icon svg { width: 22px; height: 22px; stroke: currentColor; stroke-width: 1.8; fill: none; stroke-linecap: round; stroke-linejoin: round; }
    .doc-card strong { display: block; font-size: 15px; color: var(--ink); }
    .doc-card span { display: block; margin-top: 2px; font-size: 13px; color: var(--muted); }

    /* Ajakan + bantuan */
    .cta-grid { display: grid; gap: 20px; align-items: stretch; }
    @media (min-width: 1024px) { .cta-grid { grid-template-columns: 2fr 1fr; } }

    .cta-card {
        position: relative; overflow: hidden;
        background: linear-gradient(135deg, var(--gold-soft) 0%, var(--gold) 100%);
        color: var(--ink); border-radius: 20px; padding: 28px 32px;
        box-shadow: 0 10px 24px -12px rgba(247, 185, 43, 0.6);
    }
    .cta-card::after {
        content: ""; position: absolute; right: -50px; bottom: -70px;
        width: 200px; height: 200px; border-radius: 50%;
        background: rgba(255, 255, 255, 0.28); pointer-events: none;
    }
    .cta-card > * { position: relative; z-index: 1; }
    .cta-card h3 { font-size: 22px; font-weight: 800; }
    .cta-card p { margin-top: 8px; max-width: 480px; font-size: 14px; line-height: 1.6; color: rgba(58, 36, 21, 0.82); }
    .cta-card .btn-primary { margin-top: 22px; display: inline-flex; align-items: center; gap: 8px; }
    .cta-card .btn-primary svg { width: 16px; height: 16px; stroke: currentColor; stroke-width: 2.2; fill: none; stroke-linecap: round; stroke-linejoin: round; }

    .help-card {
        display: flex; flex-direction: column; justify-content: center;
        background: var(--white); border: 1px solid var(--line); border-radius: 20px;
        padding: 26px; box-shadow: 0 1px 2px rgba(58, 36, 21, 0.04);
    }
    .help-card h3 { font-size: 18px; font-weight: 800; color: var(--ink); }
    .help-card p { margin: 8px 0 20px; font-size: 14px; line-height: 1.6; color: var(--muted); }

    .cta-closed {
    display: inline-block; margin-top: 22px; padding: 11px 18px;
    background: rgba(255, 255, 255, 0.55); border-radius: 10px;
    font-size: 14px; font-weight: 700; color: var(--ink);
}
</style>
@endpush

@section('content')

    <div class="guide-header">
        <h2>Panduan Pengisian Formulir</h2>
        <p>Baca langkah dan pengingat di bawah ini dulu supaya data Ananda terisi dengan benar.</p>
    </div>

    <!-- Langkah -->
    <h3 class="section-title">Langkah Mengisi Formulir</h3>
    <div class="guide-steps">
        <div class="guide-step">
            <div class="guide-number">1</div>
            <h4>Siapkan berkas</h4>
            <p>Siapkan Kartu Keluarga, akta kelahiran, dan pas foto Ananda dalam bentuk foto atau scan yang jelas.</p>
        </div>
        <div class="guide-step">
            <div class="guide-number">2</div>
            <h4>Isi data</h4>
            <p>Lengkapi data Ananda dan orang tua sesuai dengan dokumen asli.</p>
        </div>
        <div class="guide-step">
            <div class="guide-number">3</div>
            <h4>Unggah berkas</h4>
            <p>Unggah ketiga berkas pada kolom yang tersedia di formulir.</p>
        </div>
        <div class="guide-step">
            <div class="guide-number">4</div>
            <h4>Periksa lalu kirim</h4>
            <p>Periksa kembali semua isian, lalu kirim formulir dan tunggu verifikasi dari panitia.</p>
        </div>
    </div>

    <!-- Perhatian -->
    <section class="attention">
        <div class="attention-head">
            <div class="attention-icon">
                <svg viewBox="0 0 24 24"><path d="M12 8v5M12 16.5v.01M10.3 3.9L2.5 17.5A2 2 0 004.2 20.5h15.6a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
            </div>
            <h3>Perhatikan Sebelum Mengisi</h3>
        </div>

        <ul class="attention-list">
            @foreach ([
                ['Samakan dengan dokumen asli', 'Isi nama dan tanggal lahir persis seperti yang tertulis di Kartu Keluarga dan akta kelahiran.'],
                ['Pastikan berkas jelas', 'Foto atau scan tidak buram, tidak terpotong, dan seluruh tulisan terbaca.'],
                ['Gunakan nomor HP aktif', 'Nomor ini dipakai panitia untuk menghubungi Ayah/Bunda.'],
                ['Periksa sebelum mengirim', 'Cek kembali semua isian sebelum menekan tombol kirim.'],
            ] as [$judul, $isi])
                <li>
                    <div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
                    <div>
                        <strong>{{ $judul }}</strong>
                        <span>{{ $isi }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>

    <!-- Berkas -->
    <h3 class="section-title">Berkas yang Perlu Disiapkan</h3>
    <div class="docs">
        @foreach ([
            ['Kartu Keluarga (KK)', 'PDF atau JPG, maks 5 MB'],
            ['Akta kelahiran', 'PDF atau JPG, maks 5 MB'],
            ['Pas foto Ananda', 'JPG, maks 5 MB'],
        ] as [$nama, $format])
            <div class="doc-card">
                <div class="doc-icon">
                    <svg viewBox="0 0 24 24"><path d="M7 3h7l5 5v13H7zM14 3v5h5M10 13h6M10 17h6"/></svg>
                </div>
                <div>
                    <strong>{{ $nama }}</strong>
                    <span>{{ $format }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Ajakan + bantuan -->
    <div class="cta-grid">
        <section class="cta-card">
            <h3>Sudah siap? Mulai pendaftaran Ananda</h3>
            <p>Pastikan ketiga berkas sudah siap, lalu lanjut mengisi formulir.</p>
            @if ($keadaan === 'dibuka')
            <a href="{{ route('formulir.isi') }}" class="btn-primary">
                Isi Formulir Sekarang
                <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        @else
            <p class="cta-closed">{{ $pesan }}</p>
        @endif
        </section>

        <section class="help-card">
            <h3>Butuh bantuan?</h3>
            <p>Hubungi panitia lewat WhatsApp jika ada pertanyaan saat mengisi formulir.</p>
            <a href="https://wa.me/6285892399786" target="_blank" rel="noopener" class="btn-outline">
                <svg viewBox="0 0 24 24"><path d="M21 12c0 4.4-4 8-9 8a9.9 9.9 0 01-4.3-.95L3 20l1.4-3.7C3.5 15 3 13.6 3 12c0-4.4 4-8 9-8s9 3.6 9 8z"/></svg>
                Hubungi Admin
            </a>
        </section>
    </div>

@endsection