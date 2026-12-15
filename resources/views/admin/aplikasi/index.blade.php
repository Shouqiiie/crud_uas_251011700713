@extends('layouts.admin')

@section('title', 'Kelola Aplikasi Mobile')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="ad-page-title">Data Aplikasi Mobile</h1>
        <p class="ad-page-subtitle">
            Total <span class="ad-mono">{{ $aplikasi->count() }}</span> aplikasi tersimpan di database
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.aplikasi.pdf') }}" class="btn btn-ad-outline btn-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="12" y1="18" x2="12" y2="12"></line>
                <polyline points="9 15 12 18 15 15"></polyline>
            </svg>
            <span>Export PDF</span>
        </a>
        <a href="{{ route('admin.aplikasi.create') }}" class="btn btn-ad-primary btn-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>Tambah Aplikasi</span>
        </a>
    </div>
</div>

<div class="directory-panel directory-list">
    @if ($aplikasi->isEmpty())
        <div class="ad-empty border-0 py-5">
            <h2 class="h5 fw-semibold mb-2">Belum ada data aplikasi mobile</h2>
            <p class="text-secondary mb-3">Tambahkan data pertama agar tampil pada katalog publik dan laporan PDF.</p>
            <a href="{{ route('admin.aplikasi.create') }}" class="btn btn-ad-primary">Tambah Aplikasi Pertama</a>
        </div>
    @else
        <div class="directory-table-host">
            <table id="aplikasiTable" class="table directory-table w-100" aria-label="Data aplikasi mobile">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama Aplikasi</th>
                        <th>Developer</th>
                        <th>Versi</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aplikasi as $app)
                        <tr>
                            <td class="ad-mono text-secondary">{{ $app->id_aplikasi }}</td>
                            <td>
                                <img
                                    src="{{ $app->gambar_url }}"
                                    alt="Ikon {{ $app->nama_aplikasi }}"
                                    class="directory-table-thumb"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder-app.png') }}';"
                                >
                            </td>
                            <td class="fw-semibold">{{ $app->nama_aplikasi }}</td>
                            <td class="text-secondary">{{ $app->developer }}</td>
                            <td><span class="ad-version">v{{ ltrim($app->versi, 'vV') }}</span></td>
                            <td class="text-secondary directory-description">
                                {{ \Illuminate\Support\Str::limit($app->deskripsi, 90) }}
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.aplikasi.edit', $app) }}" class="btn btn-sm ad-edit" aria-label="Edit {{ $app->nama_aplikasi }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="m4 16 12-12a2.8 2.8 0 0 1 4 4L8 20l-5 1zM14 6l4 4"/></svg>
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-sm ad-delete"
                                        aria-label="Hapus {{ $app->nama_aplikasi }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-action="{{ route('admin.aplikasi.destroy', $app) }}"
                                        data-name="{{ $app->nama_aplikasi }}"
                                    >
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7"/></svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: 1px solid var(--ad-border); border-radius: var(--ad-radius-md);">
            <div class="modal-header border-bottom">
                <h2 class="modal-title h6 fw-semibold" id="deleteModalLabel">Konfirmasi hapus data</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0 text-secondary">
                    Apakah Anda yakin ingin menghapus <strong class="text-dark" id="deleteAppName">aplikasi ini</strong>?
                    Data dan file gambar terkait akan dihapus dari sistem.
                </p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-ad-outline" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-ad-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
