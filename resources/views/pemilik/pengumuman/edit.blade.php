@extends('layouts.pemilik')

@section('content')
<div class="page-heading">
    <div>
        <h1>Edit Pengumuman</h1>
        <p>Perbarui informasi pengumuman Kost Harmoni.</p>
    </div>

    <a href="{{ route('pemilik.pengumuman.show', $pengumuman) }}"
       class="btn-secondary">
        Kembali
    </a>
</div>

@if($errors->any())
    <div class="alert-danger">
        <strong>Periksa kembali data yang dimasukkan:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <form
        action="{{ route('pemilik.pengumuman.update', $pengumuman) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="form-section">
            <h3>Informasi Pengumuman</h3>

            <div class="form-group">
                <label for="judul">Judul Pengumuman</label>
                <input
                    type="text"
                    name="judul"
                    id="judul"
                    value="{{ old('judul', $pengumuman->judul) }}"
                    maxlength="255"
                    required
                >
            </div>

            <div class="form-group">
                <label for="kategori">Kategori Pengumuman</label>
                <input
                    type="text"
                    name="kategori"
                    id="kategori"
                    list="daftarKategori"
                    value="{{ old('kategori', $pengumuman->kategori) }}"
                    maxlength="100"
                    required
                >

                <datalist id="daftarKategori">
                    <option value="Informasi">
                    <option value="Fasilitas">
                    <option value="Pembayaran">
                    <option value="Peraturan">
                    <option value="Kegiatan">
                    <option value="Lainnya">
                </datalist>
            </div>

            <div class="form-group">
                <label for="isi">Isi Pengumuman</label>
                <textarea
                    name="isi"
                    id="isi"
                    rows="7"
                    required
                >{{ old('isi', $pengumuman->isi) }}</textarea>
            </div>
        </div>

        <div class="form-section">
            <h3>Gambar Pengumuman</h3>

            @if($pengumuman->gambar)
                <div class="announcement-preview" id="gambarLamaContainer">
                    <p>Gambar saat ini:</p>

                    <img
                        src="{{ asset('storage/' . $pengumuman->gambar) }}"
                        alt="Gambar pengumuman saat ini"
                    >
                </div>
            @endif

            <div class="form-group">
                <label for="gambar">Ganti Gambar (Opsional)</label>

                <input
                    type="file"
                    name="gambar"
                    id="gambar"
                    accept="image/jpeg,image/png,image/webp"
                >

                <small>
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
            </div>

            <div
                id="previewContainer"
                class="announcement-preview"
                style="display:none;"
            >
                <p>Preview gambar baru:</p>
                <img id="previewGambar" src="" alt="Preview gambar baru">
            </div>
        </div>

        <div class="form-section">
            <h3>Pengaturan Publikasi</h3>

            <div class="form-group">
                <label for="status_pengumuman">Status Pengumuman</label>

                <select
                    name="status_pengumuman"
                    id="status_pengumuman"
                    required
                >
                    <option value="draft"
                        {{ old('status_pengumuman', $pengumuman->status_pengumuman) == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="dipublikasikan"
                        {{ old('status_pengumuman', $pengumuman->status_pengumuman) == 'dipublikasikan' ? 'selected' : '' }}>
                        Dipublikasikan
                    </option>

                    <option value="diarsipkan"
                        {{ old('status_pengumuman', $pengumuman->status_pengumuman) == 'diarsipkan' ? 'selected' : '' }}>
                        Diarsipkan
                    </option>
                </select>
            </div>

            <div class="form-group" id="tanggalPublishGroup">
                <label for="tanggal_publish">Tanggal Publikasi</label>

                <input
                    type="date"
                    name="tanggal_publish"
                    id="tanggal_publish"
                    value="{{ old(
                        'tanggal_publish',
                        $pengumuman->tanggal_publish
                            ? \Carbon\Carbon::parse($pengumuman->tanggal_publish)->format('Y-m-d')
                            : now()->format('Y-m-d')
                    ) }}"
                >

                <small>
                    Tanggal publikasi digunakan ketika status pengumuman adalah Dipublikasikan.
                </small>
            </div>

            <div class="pinned-option">
                <label>
                    <input
                        type="checkbox"
                        name="is_pinned"
                        value="1"
                        {{ old('is_pinned', $pengumuman->is_pinned) ? 'checked' : '' }}
                    >

                    <span>
                        <strong>Sematkan Pengumuman</strong>
                        <small>
                            Tandai pengumuman sebagai informasi penting.
                        </small>
                    </span>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('pemilik.pengumuman.show', $pengumuman) }}"
               class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-green">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    const inputGambar = document.getElementById('gambar');
    const previewContainer = document.getElementById('previewContainer');
    const previewGambar = document.getElementById('previewGambar');

    inputGambar.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            previewGambar.src = URL.createObjectURL(file);
            previewContainer.style.display = 'block';
        } else {
            previewContainer.style.display = 'none';
            previewGambar.src = '';
        }
    });

    const statusPengumuman = document.getElementById('status_pengumuman');
    const tanggalPublishGroup = document.getElementById('tanggalPublishGroup');
    const tanggalPublish = document.getElementById('tanggal_publish');

    function toggleTanggalPublish() {
        const isPublished = statusPengumuman.value === 'dipublikasikan';

        tanggalPublishGroup.style.display = isPublished ? 'flex' : 'none';
        tanggalPublish.disabled = !isPublished;
    }

    statusPengumuman.addEventListener('change', toggleTanggalPublish);
    toggleTanggalPublish();
</script>
@endsection