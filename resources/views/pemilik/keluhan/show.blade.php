@extends('layouts.pemilik')

@section('content')

    <div class="page-heading">
        <div>
            <h1>Detail Keluhan</h1>
            <p>Informasi dan penanganan keluhan penghuni Kostify.</p>
        </div>

        <a href="{{ route('pemilik.keluhan.index') }}" class="btn-secondary">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-danger">
            <strong>Periksa kembali data berikut:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $statusLabels = [
            'menunggu' => 'Menunggu',
            'diproses' => 'Sedang Diproses',
            'selesai' => 'Selesai',
        ];

        $status = $keluhan->status_keluhan;
        $kamar = $keluhan->sewa?->pengajuanSewa?->kamar;
    @endphp

    <div class="card">
        <div class="complaint-status-heading">
            <div>
                <h3>Status Keluhan</h3>
                <p>Pantau perkembangan penanganan keluhan.</p>
            </div>

            <span class="badge status-{{ $status }}">
                {{ $statusLabels[$status] ?? $status }}
            </span>
        </div>
    </div>

    <div class="card">
        <h3>Informasi Penghuni</h3>

        <div class="complaint-detail-grid">

            <div class="complaint-detail-item">
                <small>Nama Penghuni</small>
                <strong>
                    {{ $keluhan->user?->name ?? '-' }}
                </strong>
            </div>

            <div class="complaint-detail-item">
                <small>Email</small>
                <strong>
                    {{ $keluhan->user?->email ?? '-' }}
                </strong>
            </div>

            <div class="complaint-detail-item">
                <small>Nomor Telepon</small>
                <strong>
                    {{ $keluhan->user?->no_telepon ?? '-' }}
                </strong>
            </div>

            <div class="complaint-detail-item">
                <small>Nomor Kamar</small>
                <strong>
                    {{ $kamar?->nomor_kamar ?? '-' }}
                </strong>
            </div>

        </div>
    </div>

    <div class="card">
        <h3>Informasi Keluhan</h3>

        <div class="complaint-detail-grid">

            <div class="complaint-detail-item">
                <small>Judul Keluhan</small>
                <strong>
                    {{ $keluhan->judul }}
                </strong>
            </div>

            <div class="complaint-detail-item">
                <small>Kategori</small>
                <strong>
                    {{ ucfirst($keluhan->kategori) }}
                </strong>
            </div>

            <div class="complaint-detail-item">
                <small>Tanggal Pengajuan</small>
                <strong>
                    {{ $keluhan->created_at?->format('d/m/Y H:i') ?? '-' }}
                </strong>
            </div>

        </div>

        <div class="complaint-description">
            <small>Deskripsi Keluhan</small>
            <p>{{ $keluhan->deskripsi }}</p>
        </div>
    </div>


    <div class="card">
        <h3>Lampiran Keluhan</h3>

        @if($keluhan->lampiran)

            <div class="complaint-attachment">
                <div class="complaint-attachment-info">

                    <span class="attachment-icon">
                        FILE
                    </span>

                    <div>
                        <strong>Lampiran Keluhan</strong>
                        <small>File yang dikirim oleh penghuni.</small>
                    </div>

                </div>

                <a href="{{ asset('storage/' . $keluhan->lampiran) }}" target="_blank" rel="noopener noreferrer"
                    class="complaint-attachment-link">
                    Lihat Lampiran
                </a>
            </div>

        @else

            <p class="complaint-empty">
                Tidak ada lampiran pada keluhan ini.
            </p>

        @endif
    </div>

    @if($keluhan->tanggapan)
        <div class="card">
            <h3>Tanggapan Pemilik Kos</h3>

            <div class="complaint-response">
                <p>{{ $keluhan->tanggapan }}</p>

                <div class="response-meta">
                    Ditanggapi oleh

                    <strong>
                        {{ $keluhan->penanggap?->name ?? '-' }}
                    </strong>

                    @if($keluhan->ditanggapi_pada)
                        pada
                        {{ \Carbon\Carbon::parse($keluhan->ditanggapi_pada)->format('d/m/Y H:i') }}
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if($status !== 'selesai')

        <div class="card">
            <div class="complaint-management-heading">
                <h3>Penanganan Keluhan</h3>

                <p>
                    Perbarui status keluhan dan berikan tanggapan kepada penghuni.
                </p>
            </div>

            <form action="{{ route('pemilik.keluhan.update', $keluhan) }}" method="POST" class="complaint-management-form">
                @csrf
                @method('PUT')

                <div class="complaint-form-group">
                    <label for="status_keluhan">Status Keluhan</label>

                    <select name="status_keluhan" id="status_keluhan" required>
                        <option value="" disabled {{ old('status_keluhan', $status) === 'menunggu' ? 'selected' : '' }}>
                            Pilih status penanganan
                        </option>

                        <option value="diproses" {{ old('status_keluhan', $status) === 'diproses' ? 'selected' : '' }}>
                            Sedang Diproses
                        </option>

                        <option value="selesai" {{ old('status_keluhan') === 'selesai' ? 'selected' : '' }}>
                            Selesaikan Keluhan
                        </option>
                    </select>
                </div>

                <div class="complaint-form-group">
                    <label for="tanggapan">Tanggapan Pemilik Kos</label>

                    <textarea name="tanggapan" id="tanggapan" rows="5"
                        placeholder="Tuliskan tanggapan atau informasi penyelesaian keluhan...">{{ old('tanggapan', $keluhan->tanggapan) }}</textarea>

                    <small>
                        Tanggapan wajib diisi apabila status diubah menjadi Selesai.
                    </small>
                </div>

                <div class="complaint-form-actions">
                    <button type="submit" class="complaint-submit-button"
                        onclick="return confirm('Apakah kamu yakin ingin memperbarui penanganan keluhan?')">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>

    @else

        <div class="card">
            <h3>Keluhan Telah Diselesaikan</h3>

            <p class="complaint-empty">
                Keluhan ini sudah selesai ditangani dan tidak dapat diproses kembali.
            </p>
        </div>

    @endif

@endsection