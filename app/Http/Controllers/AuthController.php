<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
 
class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }
 
    public function login(Request $request)
    {
        $request->validate([
            'user_number' => 'required',
            'password'    => 'required',
        ], [
            'user_number.required' => 'El número de usuario es requerido.',
            'password.required'    => 'La contraseña es requerida.',
        ]);
 
        $user = User::where('user_number', $request->user_number)->first();
 
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'user_number' => 'Número de usuario o contraseña incorrectos.',
            ])->withInput($request->only('user_number'));
        }
 
        Auth::login($user);
        $request->session()->regenerate();
 
        return $this->redirectByRole($user);
    }
 
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
 
    private function redirectByRole($user)
    {
        if ($user->role === 'Admin' || $user->role === 'Empleado') {
            return redirect()->route('orders.index');
        }
        return redirect()->route('catalog.index');
    }
}