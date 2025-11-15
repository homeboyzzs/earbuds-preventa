<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PreVenta; 

class AdminLoginController extends Controller
{
    // Credenciales Ficticias 
    private $user = 'admin';
    private $pass = '12345';

    // RUTA 1: Muestra la lista O el formulario de login
    public function index()
    {
        
        if (!session('admin_logged_in')) {
            // Si NO está logueado, muestra el formulario de login
            return view('admin.login'); 
        }

        // Si está logueado, muestra la lista de preventas
        $preventas = PreVenta::orderBy('created_at', 'desc')->get();
        return view('preventas.index', compact('preventas'));
    }

    // RUTA 2: Procesa el formulario de login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($request->username === $this->user && $request->password === $this->pass) {
            session()->put('admin_logged_in', true);
            return redirect()->route('admin.dashboard')->with('success', '¡Acceso de administrador concedido!');
        }

        return back()->withErrors(['error' => 'Credenciales inválidas. Intenta con "admin" y "12345".']);
    }

    // RUTA 3: Cierra la sesión
    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect('/')->with('success', 'Sesión cerrada correctamente.');
    }
}