<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'Admin' || $user->role === 'Empleado') {
            $orders = Order::with('user')->orderBy('created_at', 'desc')->get();
        } else {
            $orders = Order::where('user_id', $user->id)->get();
        }
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        Order::create([
            'user_id'          => auth()->id(),
            'producto_nombre'  => $request->producto_nombre,
            'precio_unitario'  => $request->producto_precio,
            'cantidad'         => $request->cantidad ?? 1,
            'status'           => 'pendiente',
        ]);
        return redirect()->route('orders.index')->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);
        return redirect()->route('orders.index')->with('success', 'Estado actualizado.');
    }

    public function destroy(string $id)
    {
        Order::findOrFail($id)->delete();
        return redirect()->route('orders.index')->with('success', 'Pedido eliminado.');
    }

    public function create() {}
    public function show(string $id) {}
    public function edit(string $id) {}
}