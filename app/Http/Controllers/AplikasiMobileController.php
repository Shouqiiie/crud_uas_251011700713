<?php

namespace App\Http\Controllers;

use App\Models\AplikasiMobile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class AplikasiMobileController extends Controller
{
    public function index(): View
    {
        $aplikasi = AplikasiMobile::orderBy('id_aplikasi', 'desc')->get();

        return view('admin.aplikasi.index', compact('aplikasi'));
    }

    public function create(): View
    {
        return view('admin.aplikasi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAplikasi($request, true);
        $gambarPath = $this->storeImage($request->file('gambar'));

        try {
            AplikasiMobile::create([
                'nama_aplikasi' => trim($validated['nama_aplikasi']),
                'developer' => trim($validated['developer']),
                'versi' => trim($validated['versi']),
                'deskripsi' => trim($validated['deskripsi']),
                'gambar' => $gambarPath,
            ]);
        } catch (Throwable $e) {
            Storage::disk('public')->delete($gambarPath);
            Log::error('Gagal menyimpan aplikasi mobile baru.', ['error' => $e->getMessage()]);

            return back()
                ->withInput($request->except('gambar'))
                ->with('error', 'Data gagal disimpan. Silakan coba kembali.');
        }

        return redirect()
            ->route('admin.aplikasi.index')
            ->with('success', 'Data aplikasi berhasil ditambahkan.');
    }

    public function edit(AplikasiMobile $aplikasi): View
    {
        return view('admin.aplikasi.edit', compact('aplikasi'));
    }

    public function update(Request $request, AplikasiMobile $aplikasi): RedirectResponse
    {
        $validated = $this->validateAplikasi($request, false);
        $oldPath = $aplikasi->gambar;
        $newPath = null;

        if ($request->hasFile('gambar')) {
            $newPath = $this->storeImage($request->file('gambar'));
        }

        try {
            $aplikasi->update([
                'nama_aplikasi' => trim($validated['nama_aplikasi']),
                'developer' => trim($validated['developer']),
                'versi' => trim($validated['versi']),
                'deskripsi' => trim($validated['deskripsi']),
                'gambar' => $newPath ?? $oldPath,
            ]);
        } catch (Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            Log::error('Gagal memperbarui aplikasi mobile.', ['id' => $aplikasi->id_aplikasi, 'error' => $e->getMessage()]);

            return back()
                ->withInput($request->except('gambar'))
                ->with('error', 'Perubahan data gagal disimpan. Silakan coba kembali.');
        }

        if ($newPath && $oldPath && $oldPath !== $newPath) {
            $this->deleteUnusedImage($oldPath);
        }

        return redirect()
            ->route('admin.aplikasi.index')
            ->with('success', 'Data aplikasi berhasil diperbarui.');
    }

    public function destroy(AplikasiMobile $aplikasi): RedirectResponse
    {
        $path = $aplikasi->gambar;

        try {
            $aplikasi->delete();
        } catch (Throwable $e) {
            Log::error('Gagal menghapus aplikasi mobile.', ['id' => $aplikasi->id_aplikasi, 'error' => $e->getMessage()]);

            return back()->with('error', 'Data gagal dihapus. Silakan coba kembali.');
        }

        if ($path) {
            $this->deleteUnusedImage($path);
        }

        return redirect()
            ->route('admin.aplikasi.index')
            ->with('success', 'Data aplikasi berhasil dihapus.');
    }

    private function storeImage(UploadedFile $file): string
    {
        $disk = Storage::disk('public');
        $path = 'aplikasi/'.$file->hashName();
        try {
            $bytes = $file->get();
            if ($bytes && $disk->put($path, $bytes) && $disk->get($path) === $bytes) {
                return $path;
            }
        } catch (Throwable $e) {
            report($e);
        }

        Log::error('Gambar aplikasi gagal ditulis atau dibaca kembali.');
        throw ValidationException::withMessages(['gambar' => 'Gambar gagal disimpan. Data belum diubah. Silakan coba lagi.']);
    }

    private function validateAplikasi(Request $request, bool $isCreate): array
    {
        $imageRule = $isCreate
            ? ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048']
            : ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'];

        return $request->validate([
            'nama_aplikasi' => ['required', 'string', 'max:150'],
            'developer' => ['required', 'string', 'max:150'],
            'versi' => ['required', 'string', 'max:50'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'gambar' => $imageRule,
        ], [
            'nama_aplikasi.required' => 'Nama aplikasi wajib diisi.',
            'nama_aplikasi.max' => 'Nama aplikasi maksimal 150 karakter.',
            'developer.required' => 'Nama developer wajib diisi.',
            'developer.max' => 'Nama developer maksimal 150 karakter.',
            'versi.required' => 'Versi aplikasi wajib diisi.',
            'versi.max' => 'Versi aplikasi maksimal 50 karakter.',
            'deskripsi.required' => 'Deskripsi aplikasi wajib diisi.',
            'deskripsi.max' => 'Deskripsi aplikasi maksimal 5000 karakter.',
            'gambar.required' => 'Gambar aplikasi wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar yang valid.',
            'gambar.mimes' => 'Format gambar yang didukung hanya JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function deleteUnusedImage(string $path): void
    {
        if (! str_starts_with($path, 'aplikasi/')) {
            return;
        }

        $stillUsed = AplikasiMobile::where('gambar', $path)->exists();
        if (! $stillUsed) {
            try {
                Storage::disk('public')->delete($path);
            } catch (Throwable $e) {
                Log::warning('Gagal membersihkan file gambar lama.', ['path' => $path, 'error' => $e->getMessage()]);
            }
        }
    }
}
