<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Historyb;

class HistorybController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'Admin' || $user->role === 'Empleado') {
            $historybs = Historyb::with('user')->orderBy('created_at', 'desc')->get();
        } else {
            $historybs = Historyb::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        }
        return view('historyb.index', compact('historybs'));
    }

    public function show(string $id)
    {
        $historyb = Historyb::findOrFail($id);
        return view('historyb.show', compact('historyb'));
    }

    public function create() {}
    public function store(Request $request) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}