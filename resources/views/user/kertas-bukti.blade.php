@php
    $sekolah = config('sekolah');
    $tgl = fn ($d) => $d ? $d->translatedFormat('d F Y') : '-';
@endphp

<div class="bukti">

    <!-- Kop -->
    <table class="kop">
        <tr>
            @if ($logo)
                <td class="logo-cell"><img src="{{ $logo }}" alt=""></td>
            @endif
            <td class="teks">
                <div class="sekolah">{{ $sekolah['nama'] }}</div>
                <div class="alamat">{{ $sekolah['alamat'] }}</div>
                <div class="alamat">Telp. {{ $sekolah['telepon'] }}</div>
            </td>
            @if ($logo)
                <td class="logo-cell"></td>
            @endif
        </tr>
    </table>
    <div class="garis"></div>

    <!-- Judul -->
    <div class="judul">BUKTI PENDAFTARAN</div>
    <div class="nomor">Nomor: <strong>{{ $p->nomor_pendaftaran }}</strong></div>
    <div class="status">DITERIMA</div>

    <!-- Data Ananda -->
    <div class="bagian">Data Ananda</div>
    <table class="data">
        @foreach ([
            ['NIK',            $p->nik],
            ['Nama lengkap',   $p->nama_lengkap],
            ['Jenis kelamin',  $p->jenis_kelamin],
            ['Tempat lahir',   $p->tempat_lahir],
            ['Tanggal lahir',  $tgl($p->tanggal_lahir)],
        ] as [$k, $v])
            <tr>
                <td class="label">{{ $k }}</td>
                <td class="sep">:</td>
                <td class="nilai">{{ $v ?: '-' }}</td>
            </tr>
        @endforeach
    </table>

    <!-- Data orang tua -->
    <div class="bagian">Data Orang Tua</div>
    <table class="data">
        @foreach ([
            ['Nama ayah', $p->nama_ayah],
            ['Nama ibu',  $p->nama_ibu],
            ['Nomor HP',  $p->no_hp],
        ] as [$k, $v])
            <tr>
                <td class="label">{{ $k }}</td>
                <td class="sep">:</td>
                <td class="nilai">{{ $v ?: '-' }}</td>
            </tr>
        @endforeach
    </table>

    <!-- Informasi pendaftaran -->
    <div class="bagian">Informasi Pendaftaran</div>
    <table class="data">
        @foreach ([
            ['Nomor pendaftaran',        $p->nomor_pendaftaran],
            ['Formulir dikirim pada',    $tgl($p->created_at)],
            ['Status',                   'Diterima'],
        ] as [$k, $v])
            <tr>
                <td class="label">{{ $k }}</td>
                <td class="sep">:</td>
                <td class="nilai">{{ $v }}</td>
            </tr>
        @endforeach
    </table>

    <!-- Informasi daftar ulang -->
    <div class="bagian">Informasi Daftar Ulang</div>
    <div class="info">
        {!! nl2br(e($p->catatan_admin ?: 'Silakan lanjutkan dengan daftar ulang ke sekolah sesuai jadwal dari panitia.')) !!}
    </div>

    <!-- Penutup -->
    <table class="penutup">
        <tr>
            <td class="kiri">
                Harap membawa bukti ini saat daftar ulang ke sekolah.<br>
                Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB
            </td>
            <td class="ttd">
                <div>Panitia PPDB</div>
                <div>{{ $sekolah['nama'] }}</div>
                <div class="ruang"></div>
                <div class="garis-ttd"></div>
                <div class="ket">Tanda tangan dan stempel</div>
            </td>
        </tr>
    </table>

</div>