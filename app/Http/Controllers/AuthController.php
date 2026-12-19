<?php 
namespace App\Http\Controllers; 
use App\Models\User; 

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 
class AuthController extends Controller 
{ 
public function showLogin() 
{ 
return view('auth.login'); 
} 
public function showRegister() 
{ 
return view('auth.register'); 
} 
public function login(Request $request) 
{ 
$data = $request->validate(['email' => 'required|email', 'password' 
=> 'required']); 
if (! Auth::attempt($data)) { 
return back()->withErrors(['email' => 'Email atau kata sandi 
salah.'])->onlyInput('email'); 
} 
$request->session()->regenerate(); 
return redirect()->intended(Auth::user()->role === 'admin' ? 
route('admin.dashboard') : route('home')); 
} 
public function register(Request $request) 
{ 
$data = $request->validate([ 
'name' => 'required|string|max:100', 
'email' => 'required|email|unique:users', 
'phone' => 'required|string|max:20', 
'address' => 'nullable|string', 
'password' => 'required|min:8|confirmed', 
]); 
Auth::login(User::create($data)); 
$request->session()->regenerate(); 
return redirect()->route('home')->with('success', 'Akun berhasil 
dibuat.'); 

} 
public function logout(Request $request) 
{ 
Auth::logout(); 
$request->session()->invalidate(); 
$request->session()->regenerateToken(); 
return redirect()->route('home'); 
} 
}