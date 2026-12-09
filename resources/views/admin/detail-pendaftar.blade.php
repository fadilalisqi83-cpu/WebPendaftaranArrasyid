@extends('layouts.layoutadmin')

@section('title', 'Detail Pendaftar')
@section('page_title', 'Data Pendaftar')

@push('styles')
<style>
    .admin-wrap { width: 100%; max-width: 860px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; }
    .back { display: inline-block; font-size: 14px; font-weight: 600; color: var(--muted); }
    .back:hover { color: var(--ink); }
    .admin-title { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-top: 8px; }
    .admin-title h2 { font-size: 28px; font-weight: 800; color: var(--ink); }

    .badge { display: inline-block; white-space: nowrap; padding: 5px 13px; border-radius: 99px; font-size: 13px; font-weight: 700; }
    .badge-warning { background: var(--gold-tint); color: #8A5A00; }
    .badge-success { background: #DCF5E6; color: #17653B; }
    .badge-danger  { background: #FDE4E1; color: #9B2C20; }

    .ok-box {
        background: #EAF8EF; border: 1px solid #BFE8CF; color: #17653B;
        border-radius: 14px; padding: 14px 18px; font-size: 14px; line-height: 1.6;
    }

    .card { background: var(--white); border: 1px solid var(--line); border-radius: 16px; padding: 24px; box-shadow: 0 1px 2px rgba(58, 36, 21, 0.04); }
    .card h3 { font-size: 16px; font-weight: 800; color: var(--ink); margin-bottom: 16px; }

    .grid { display: grid; gap: 14px 24px; }
    @media (min-width: 640px) { .grid { grid-template-columns: repeat(2, 1fr); } }
    .grid dt { font-size: 13px; color: var(--muted); }
    .grid dd { margin-top: 2px; font-size: 15px; font-weight: 600; color: var(--ink); word-break: break-word; }

    .file-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 0; border-top: 1px solid var(--line-soft); }
    .file-row:first-of-type { border-top: none; padding-top: 0; }
    .file-name { font-size: 15px; font-weight: 600; color: var(--ink); }
    .none { font-size: 14px; color: var(--muted); }
    .btn-open {
        padding: 7px 16px; border: 1.5px solid var(--brown); border-radius: 10px;
        font-size: 14px; font-weight: 700; color: var(--brown);
    }
    .btn-open:hover { background: var(--gold-wash); }

    .pills { display: flex; gap: 12px; }
    .pill { position: relative; flex: 1; }
    .pill input { position: absolute; opacity: 0; pointer-events: none; }
    .pill span {
        display: block; text-align: center; cursor: pointer;
        padding: 12px 16px; font-size: 15px; font-weight: 700; color: var(--muted);
        background: var(--white); border: 1.5px solid var(--line); border-radius: 10px;
    }
    .pill input:focus-visible + span { outline: 2px solid var(--gold); outline-offset: 2px; }
    .pill-yes input:checked + span { border-color: #17653B; background: #EAF8EF; color: #17653B; }
    .pill-no input:checked + span  { border-color: #9B2C20; background: #FEF1EF; color: #9B2C20; }

    .label { display: block; margin: 18px 0 7px; font-size: 14px; font-weight: 600; color: var(--ink); }
    textarea {
        width: 100%; padding: 12px 14px; font: inherit; font-size: 15px; color: var(--text);
        border: 1.5px solid var(--line); border-radius: 10px; resize: vertical;
    }
    textarea:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(247, 185, 43, 0.25); }
    .hint { margin-top: 6px; font-size: 13px; color: var(--muted); }
    .err { margin-top: 6px; font-size: 13px; font-weight: 500; color: #B3382A; }
    .save-row { margin-top: 18px; display: flex; justify-content: flex-end; }

    .badge-fix { background: #FFE6CC; color: #8A4300; }
    .pill-fix input:checked + span { border-color: #C2610F; background: #FFF1E2; color: #8A4300; }
    .opsi { margin: 14px 0 0; padding-left: 18px; font-size: 13px; line-height: 1.8; color: var(--muted); list-style: disc; }
    .opsi strong { color: var(--ink); }
    @media (max-width: 560px) { .pills { flex-direction: column; } }

    .badge-blue { background: #DCEBFF; color: #1B4F9C; }
    .info-blue {
        background: #EAF2FF; border: 1px solid #BFD6F7; color: #1B4F9C;
        border-radius: 14px; padding: 14px 18px; font-size: 14px; line-height: 1.6;
    }
    .info-blue strong { display: block; font-size: 15px; }
    .info-blue .lama { margin-top: 10px; padding-top: 10px; border-top: 1px dashed #BFD6F7; }

</style>
@endpush

@section('content')
<div class="admin-wrap">

    @php    
        $statusInfo = [
            'menunggu'         => ['Menunggu verifikasi', 'badge-warning'],
            'sudah_diperbaiki' => ['Sudah diperbaiki',    'badge-blue'],
            'perlu_perbaikan'  => ['Perlu diperbaiki',    'badge-fix'],
            'diterima'         => ['Diterima',            'badge-success'],
            'ditolak'          => ['Ditolak',             'badge-danger'],
        ];
        [$label, $kelas] = $statusInfo[$pendaftaran->status] ?? ['Menunggu verifikasi', 'badge-warning'];

        $detail = [
            ['NIK',           $pendaftaran->nik ?: '-'],
            ['Jenis kelamin', $pendaftaran->jenis_kelamin ?: '-'],
            ['Tempat lahir',  $pendaftaran->tempat_lahir ?: '-'],
            ['Tanggal lahir', $pendaftaran->tanggal_lahir?->translatedFormat('d F Y') ?? '-'],
            ['Nama ayah',     $pendaftaran->nama_ayah ?: '-'],
            ['Nama ibu',      $pendaftaran->nama_ibu ?: '-'],
            ['Nomor HP',      $pendaftaran->no_hp ?: '-'],
            ['Dikirim',       $pendaftaran->created_at->translatedFormat('d F Y')],
        ];
    @endphp

    <div>
        <a href="{{ route('admin.pendaftar.index') }}" class="back">&larr; Kembali ke data pendaftar</a>
        <div class="admin-title">
            <h2>{{ $pendaftaran->nama_lengkap ?: 'Data belum lengkap' }}</h2>
            <span class="badge {{ $kelas }}">{{ $label }}</span>
        </div>
    </div>

    @if (session('success'))
        <div class="ok-box" role="status">{{ session('success') }}</div>
    @endif

    @if ($pendaftaran->status === 'sudah_diperbaiki')
        <div class="info-blue">
            <strong>Orang tua sudah mengirim perbaikan</strong>
            Periksa kembali data dan berkas, lalu putuskan.
            @if ($pendaftaran->catatan_admin)
                <div class="lama">
                    <strong>Catatan admin sebelumnya</strong>
                    {!! nl2br(e($pendaftaran->catatan_admin)) !!}
                </div>
            @endif
        </div>
    @endif

    <section class="card">
        <h3>Data yang diisi</h3>
        <dl class="grid">
            @foreach ($detail as [$k, $v])
                <div>
                    <dt>{{ $k }}</dt>
                    <dd>{{ $v }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section class="card">
        <h3>Berkas</h3>
        @foreach ([['kk', 'Kartu Keluarga', 'berkas_kk'], ['akta', 'Akta kelahiran', 'berkas_akta'], ['foto', 'Pas foto', 'berkas_foto']] as [$jenis, $nama, $kolom])
            <div class="file-row">
                <span class="file-name">{{ $nama }}</span>
                @if ($pendaftaran->$kolom)
                    <a href="{{ route('admin.pendaftar.berkas', ['pendaftaran' => $pendaftaran, 'jenis' => $jenis]) }}"
                       target="_blank" rel="noopener" class="btn-open">Buka berkas</a>
                @else
                    <span class="none">Belum ada</span>
                @endif
            </div>
        @endforeach
    </section>

   <section class="card">
    <h3>Keputusan</h3>

    <form method="POST" action="{{ route('admin.pendaftar.keputusan', $pendaftaran) }}"
          onsubmit="var s = this.querySelector('input[name=status]:checked'); if (s && s.value === 'ditolak') { return confirm('Tolak pendaftaran ini? Keputusan ini final dan orang tua tidak bisa memperbaiki formulir.'); }">
        @csrf

        <div class="pills">
            <label class="pill pill-yes">
                <input type="radio" name="status" value="diterima" {{ old('status', $pendaftaran->status) === 'diterima' ? 'checked' : '' }}>
                <span>Terima</span>
            </label>
            <label class="pill pill-fix">
                <input type="radio" name="status" value="perlu_perbaikan" {{ old('status', $pendaftaran->status) === 'perlu_perbaikan' ? 'checked' : '' }}>
                <span>Minta Perbaikan</span>
            </label>
            <label class="pill pill-no">
                <input type="radio" name="status" value="ditolak" {{ old('status', $pendaftaran->status) === 'ditolak' ? 'checked' : '' }}>
                <span>Tolak</span>
            </label>
        </div>
        @error('status') <p class="err">{{ $message }}</p> @enderror

        <ul class="opsi">
            <li><strong>Terima:</strong> lolos. Isi catatan dengan info daftar ulang.</li>
            <li><strong>Minta Perbaikan:</strong> data atau berkas kurang. Orang tua bisa memperbaiki, dan kursi tetap dipegang.</li>
            <li><strong>Tolak:</strong> tidak diterima dan final. Orang tua tidak bisa memperbaiki, dan kursi dilepas.</li>
        </ul>

        <label for="catatan_admin" class="label">Catatan untuk orang tua</label>
        <textarea id="catatan_admin" name="catatan_admin" rows="4"
            placeholder="Terima: info daftar ulang. Minta Perbaikan: apa yang harus dibetulkan (contoh: foto KK buram). Tolak: alasan penolakan.">{{ old('catatan_admin', $pendaftaran->status === 'sudah_diperbaiki' ? '' : $pendaftaran->catatan_admin) }}</textarea>
        @error('catatan_admin')
            <p class="err">{{ $message }}</p>
        @else
            <p class="hint">Wajib diisi untuk Minta Perbaikan dan Tolak. Catatan ini tampil di histori orang tua.</p>
        @enderror

        <div class="save-row">
            <button type="submit" class="btn-primary">Simpan keputusan</button>
        </div>
    </form>
</section>

</div>
@endsection