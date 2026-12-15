<?php

namespace App\Http\Controllers;

use App\Models\AplikasiMobile;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PublicAplikasiController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $query = AplikasiMobile::query()->orderBy('id_aplikasi', 'desc');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_aplikasi', 'like', "%{$q}%")
                    ->orWhere('developer', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        $aplikasi = $query->paginate(9)->withQueryString();
        $totalAplikasi = AplikasiMobile::count();

        return view('public.index', compact('aplikasi', 'q', 'totalAplikasi'));
    }

    public function icon(AplikasiMobile $aplikasi): Response
    {
        $path = $aplikasi->gambar;
        abort_unless(preg_match('~^aplikasi/[\w.-]+\.(png|jpe?g)$~iD', $path), 404);
        $bytes = Storage::disk('public')->get($path);
        $mime = $bytes ? (@getimagesizefromstring($bytes)['mime'] ?? null) : null;
        abort_unless(in_array($mime, ['image/jpeg', 'image/png'], true), 404);

        return response($bytes, 200, ['Content-Type' => $mime, 'X-Content-Type-Options' => 'nosniff']);
    }

    public function show(AplikasiMobile $aplikasi): View
    {
        return view('public.show', compact('aplikasi'));
    }
}
