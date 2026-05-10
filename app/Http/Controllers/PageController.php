<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

final class PageController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function layanan(): View
    {
        return view('layanan');
    }

    public function galeri(): View
    {
        return view('galeri');
    }

    public function kontak(): View
    {
        return view('kontak');
    }
}
