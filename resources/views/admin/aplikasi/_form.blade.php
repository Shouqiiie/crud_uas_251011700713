@php
    $isEdit = isset($aplikasi);
    $image = $aplikasi->gambar_url ?? asset('assets/images/placeholder-app.png');
@endphp

<form id="app-editor" method="POST" enctype="multipart/form-data" novalidate
      action="{{ $isEdit ? route('admin.aplikasi.update', $aplikasi) : route('admin.aplikasi.store') }}">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <header>
        <a href="{{ route('admin.aplikasi.index') }}" class="ad-link">← Daftar aplikasi</a>
        <h1 class="ad-page-title mt-2">{{ $isEdit ? 'Edit aplikasi' : 'Tambah aplikasi' }}</h1>
    </header>

    <section class="directory-panel editor-info">
        <h2>Informasi aplikasi</h2>
        <div class="row g-4">
            <div class="col-sm-4">
                <label for="id_aplikasi" class="form-label">ID aplikasi</label>
                <input id="id_aplikasi" class="form-control ad-mono bg-light text-secondary" readonly
                       value="{{ $aplikasi->id_aplikasi ?? 'Otomatis' }}">
            </div>
            @foreach ([
                ['nama_aplikasi', 'Nama aplikasi', 'Contoh: NoteNest', 8, 150],
                ['developer', 'Developer', 'Contoh: Studio Nusa', 8, 150],
                ['versi', 'Versi', '1.0.0', 4, 50],
            ] as [$field, $label, $example, $width, $limit])
                <div class="col-sm-{{ $width }}">
                    <label for="{{ $field }}" class="form-label">{{ $label }} <span class="text-danger">*</span></label>
                    <input id="{{ $field }}" name="{{ $field }}" required maxlength="{{ $limit }}"
                           value="{{ old($field, $aplikasi->{$field} ?? '') }}" placeholder="{{ $example }}"
                           class="form-control @error($field) is-invalid @enderror"
                           @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                    @error($field)
                        <div id="{{ $field }}-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach
            <div class="col-12">
                <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="7" maxlength="5000" required
                          placeholder="Jelaskan kegunaan dan fitur utama aplikasi."
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-error" @enderror>{{ old('deskripsi', $aplikasi->deskripsi ?? '') }}</textarea>
                @error('deskripsi')
                    <div id="deskripsi-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </section>

    <aside class="editor-media">
        <section class="directory-panel">
            <h2>Ikon aplikasi @if ($isEdit)<small>Opsional</small>@else<span class="text-danger">*</span>@endif</h2>
            <label class="editor-upload" for="gambar">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 16V3m-5 5 5-5 5 5M4 15v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4"/>
                </svg>
                <strong>{{ $isEdit ? 'Ganti gambar' : 'Pilih gambar' }}</strong>
                <small id="image-help">JPG atau PNG · Maksimal 2 MB</small>
                <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                       aria-describedby="image-help image-status @error('gambar') image-error @enderror"
                       @error('gambar') aria-invalid="true" @enderror @required(! $isEdit)>
            </label>
            <div class="d-flex gap-2 align-items-center mt-2">
                <small id="image-status" role="status">{{ $isEdit ? 'Gambar saat ini tetap digunakan.' : 'Belum ada file dipilih.' }}</small>
                <button type="button" class="btn btn-sm btn-ad-outline ms-auto" id="clear-image" hidden>Batalkan</button>
            </div>
            @error('gambar')
                <div id="image-error" class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </section>
        <section class="editor-preview">
            <h2>Pratinjau katalog</h2>
            <article class="directory-panel">
                <div class="d-flex gap-3 align-items-center">
                    <img id="gambarPreview" src="{{ $image }}" width="56" height="56" alt="Ikon aplikasi"
                         data-fallback="{{ asset('assets/images/placeholder-app.png') }}">
                    <div>
                        <strong data-preview="nama_aplikasi">Nama aplikasi</strong>
                        <small data-preview="developer">Developer</small>
                    </div>
                </div>
                <p data-preview="deskripsi">Deskripsi aplikasi akan tampil di sini.</p>
                <span class="ad-version" data-preview="versi">Versi</span>
            </article>
        </section>
    </aside>

    <div class="editor-actions">
        <a href="{{ route('admin.aplikasi.index') }}" class="btn btn-ad-outline">Batal</a>
        <button type="submit" class="btn btn-ad-primary">{{ $isEdit ? 'Simpan perubahan' : 'Simpan aplikasi' }}</button>
    </div>
</form>
