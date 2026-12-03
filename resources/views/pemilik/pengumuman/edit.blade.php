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
    
    <div class="card announcement-edit-card">

        <form
            action="{{ route('pemilik.pengumuman.update', $pengumuman) }}"
            method="POST"
            enctype="multipart/form-data"
            class="announcement-edit-form"
        >
            @csrf
            @method('PUT')

            <div class="announcement-edit-section">

                <h3>Informasi Pengumuman</h3>

                <div class="announcement-edit-field">
                    <label for="judul">Judul Pengumuman</label>

                    <input
                        type="text"
                        name="judul"
                        id="judul"
                        value="{{ old('judul', $pengumuman->judul) }}"
                        maxlength="255"
                        placeholder="Masukkan judul pengumuman"
                        required
                    >
                </div>

                <div class="announcement-edit-field">
                    <label for="kategori">Kategori Pengumuman</label>

                    <input
                        type="text"
                        name="kategori"
                        id="kategori"
                        list="daftarKategori"
                        value="{{ old('kategori', $pengumuman->kategori) }}"
                        maxlength="100"
                        placeholder="Pilih atau masukkan kategori"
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

                <div class="announcement-edit-field">
                    <label for="isi">Isi Pengumuman</label>

                    <textarea
                        name="isi"
                        id="isi"
                        rows="7"
                        placeholder="Masukkan isi pengumuman"
                        required
                    >{{ old('isi', $pengumuman->isi) }}</textarea>
                </div>

            </div>
            
            <div class="announcement-edit-section">

                <h3>Gambar Pengumuman</h3>

                @if($pengumuman->gambar)
                    <div class="announcement-edit-preview" id="gambarLamaContainer">
                        <label>Gambar Saat Ini</label>

                        <img
                            src="{{ asset('storage/' . $pengumuman->gambar) }}"
                            alt="Gambar pengumuman saat ini"
                        >
                    </div>
                @endif

                <div class="announcement-edit-field">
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
                    class="announcement-edit-preview"
                    style="display: none;"
                >
                    <label>Preview Gambar Baru</label>

                    <img
                        id="previewGambar"
                        src=""
                        alt="Preview gambar baru"
                    >
                </div>

            </div>
            
            <div class="announcement-edit-section">

                <h3>Pengaturan Publikasi</h3>

                <div class="announcement-edit-field">
                    <label for="status_pengumuman">Status Pengumuman</label>

                    <select
                        name="status_pengumuman"
                        id="status_pengumuman"
                        required
                    >
                        <option
                            value="draft"
                            {{ old('status_pengumuman', $pengumuman->status_pengumuman) == 'draft' ? 'selected' : '' }}
                        >
                            Draft
                        </option>

                        <option
                            value="dipublikasikan"
                            {{ old('status_pengumuman', $pengumuman->status_pengumuman) == 'dipublikasikan' ? 'selected' : '' }}
                        >
                            Dipublikasikan
                        </option>

                        <option
                            value="diarsipkan"
                            {{ old('status_pengumuman', $pengumuman->status_pengumuman) == 'diarsipkan' ? 'selected' : '' }}
                        >
                            Diarsipkan
                        </option>
                    </select>
                </div>

                <div
                    class="announcement-edit-field"
                    id="tanggalPublishGroup"
                >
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
                        Tanggal publikasi digunakan ketika status pengumuman
                        adalah Dipublikasikan.
                    </small>
                </div>

                <div class="announcement-edit-pinned">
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

            
            <div class="announcement-edit-actions">

                <a
                    href="{{ route('pemilik.pengumuman.show', $pengumuman) }}"
                    class="announcement-edit-cancel"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="announcement-edit-submit"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

    <script>
        const inputGambar = document.getElementById('gambar');
        const previewContainer = document.getElementById('previewContainer');
        const previewGambar = document.getElementById('previewGambar');

        let previewUrl = null;

        if (inputGambar && previewContainer && previewGambar) {
            inputGambar.addEventListener('change', function(event) {
                const file = event.target.files[0];

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                if (file) {
                    previewUrl = URL.createObjectURL(file);
                    previewGambar.src = previewUrl;
                    previewContainer.style.display = 'flex';
                } else {
                    previewContainer.style.display = 'none';
                    previewGambar.src = '';
                }
            });
        }

        const statusPengumuman = document.getElementById('status_pengumuman');
        const tanggalPublishGroup = document.getElementById('tanggalPublishGroup');
        const tanggalPublish = document.getElementById('tanggal_publish');

        function toggleTanggalPublish() {
            const isPublished = statusPengumuman.value === 'dipublikasikan';

            tanggalPublishGroup.style.display = isPublished ? 'flex' : 'none';
            tanggalPublish.disabled = !isPublished;
        }

        if (statusPengumuman && tanggalPublishGroup && tanggalPublish) {
            statusPengumuman.addEventListener('change', toggleTanggalPublish);
            toggleTanggalPublish();
        }
    </script>

@endsection