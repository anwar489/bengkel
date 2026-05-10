<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class PageController extends Controller
{
    public function home(): View
    {
        $services = Service::query()->latest()->take(3)->get();

        return view('home', compact('services'));
    }

    public function layanan(): View
    {
        $services = Service::query()->latest()->get();

        return view('layanan', compact('services'));
    }

    public function galeri(): View
    {
        $galleries = Gallery::query()->latest()->get();

        return view('galeri', compact('galleries'));
    }

    public function kontak(): View
    {
        $services = Service::query()->orderBy('name')->get();

        return view('kontak', compact('services'));
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'service_id' => ['required', 'exists:services,id'],
            'note' => ['nullable', 'string'],
        ]);

        Order::query()->create($validated);

        return redirect()->route('kontak')->with('success', 'Pemesanan berhasil dikirim. Kami akan segera menghubungi Anda.');
    }
}
