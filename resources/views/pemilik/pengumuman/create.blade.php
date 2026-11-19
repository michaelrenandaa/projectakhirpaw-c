@extends('layouts.pemilik')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Buat Pengumuman</h1>
            <p>Buat informasi atau pemberitahuan untuk seluruh penghuni Kost Harmoni.</p>
        </div>

        <a href="{{ route('pemilik.pengumuman.index') }}" class="btn-secondary">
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
        <form action="{{ route('pemilik.pengumuman.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="form-section">
                <h3>Informasi Pengumuman</h3>

                <div class="form-group">
                    <label for="judul">Judul Pengumuman</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                        placeholder="Contoh: Pemberitahuan Jadwal Pembayaran Sewa" maxlength="255" required>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori Pengumuman</label>
                    <input type="text" id="kategori" name="kategori" list="daftarKategori" value="{{ old('kategori') }}"
                        placeholder="Pilih atau masukkan kategori" maxlength="100" required>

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
                    <textarea id="isi" name="isi" rows="7"
                        placeholder="Tuliskan informasi atau pemberitahuan yang ingin disampaikan kepada penghuni..."
                        required>{{ old('isi') }}</textarea>
                </div>
            </div>

            <div class="form-section">
                <h3>Gambar Pengumuman</h3>

                <div class="form-group">
                    <label for="gambar">Upload Gambar (Opsional)</label>

                    <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp">

                    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                </div>

                <div id="previewContainer" class="announcement-preview" style="display:none;">
                    <img id="previewGambar" src="" alt="Preview gambar pengumuman">
                </div>
            </div>

            <div class="form-section">
                <h3>Pengaturan Publikasi</h3>

                <div class="form-group">
                    <label for="status_pengumuman">Status Pengumuman</label>

                    <select name="status_pengumuman" id="status_pengumuman" required>
                        <option value="draft" {{ old('status_pengumuman', 'draft') == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>

                        <option value="dipublikasikan" {{ old('status_pengumuman') == 'dipublikasikan' ? 'selected' : '' }}>
                            Publikasikan
                        </option>

                        <option value="diarsipkan" {{ old('status_pengumuman') == 'diarsipkan' ? 'selected' : '' }}>
                            Arsipkan
                        </option>
                    </select>
                </div>

                <div class="form-group" id="tanggalPublishGroup">
                    <label for="tanggal_publish">Tanggal Publikasi</label>

                    <input type="date" name="tanggal_publish" id="tanggal_publish"
                        value="{{ old('tanggal_publish', now()->format('Y-m-d')) }}">

                    <small>Tanggal ini digunakan ketika pengumuman dipublikasikan.</small>
                </div>

                <div class="pinned-option">
                    <label>
                        <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned') ? 'checked' : '' }}>

                        <span>
                            <strong>Sematkan Pengumuman</strong>
                            <small>
                                Pengumuman akan ditandai sebagai informasi penting.
                            </small>
                        </span>
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('pemilik.pengumuman.index') }}" class="btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-green">
                    Simpan Pengumuman
                </button>
            </div>
        </form>
    </div>

    <script>
        const inputGambar = document.getElementById('gambar');
        const previewContainer = document.getElementById('previewContainer');
        const previewGambar = document.getElementById('previewGambar');

        inputGambar.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (file) {
                previewGambar.src = URL.createObjectURL(file);
                previewContainer.style.display = 'block';
            } else {
                previewContainer.style.display = 'none';
                previewGambar.src = '';
            }
        });

        // Tanggal publikasi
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