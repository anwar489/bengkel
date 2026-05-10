<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()->with('service')->latest()->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function create(): View
    {
        $services = Service::query()->orderBy('name')->get();

        return view('admin.orders.create', compact('services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'service_id' => ['required', 'exists:services,id'],
            'note' => ['nullable', 'string'],
        ]);

        Order::query()->create($validated);

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil ditambahkan.');
    }

    public function show(Order $order): View
    {
        $order->load('service');

        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order): View
    {
        $services = Service::query()->orderBy('name')->get();

        return view('admin.orders.edit', compact('order', 'services'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'service_id' => ['required', 'exists:services,id'],
            'note' => ['nullable', 'string'],
        ]);

        $order->update($validated);

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
