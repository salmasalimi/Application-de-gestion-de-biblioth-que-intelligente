<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register()
    {
        return view('auth/register');
    }

   
 

public function save(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|unique:users',
        'password' => 'required|string|min:6|confirmed',
        'site' => 'nullable|string|max:255',
        'niveau' => 'nullable|string|max:255',
        'photo' => 'nullable|image|max:2048',
    ]);

    $photoPath = null;
    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('users', 'public');
    }

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'site' => $request->site,
        'niveau' => $request->niveau,
        'photo' => $photoPath,
        'type' => 'etudiant' // ou tout autre rôle
    ]);

    return redirect()->route('login')->with('success', 'Compte créé avec succès');
}

        
    

    public function login()
    {
        return view('auth/login');
    }

    
    public function loginAction(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->type == 'admin') {
                return redirect()->route('dashboard'); // Admin dashboard
            } elseif ($user->type == 'etudiant') {
                return redirect()->route('etudiant.panel'); // Etudiant dashboard
            }
    
            //return redirect()->route('home'); // Default redirection
        }
    
        return back()->withErrors(['email' => 'Invalid credentials.']);
    }


public function logout(Request $request)
{
    Auth::guard('web')->logout();

    $request->session()->invalidate();
   

    return redirect()->route('home');
}

  public function profile(){
    return view('profile');
  }

  public function updateProfile(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        'phone' => 'nullable|string|max:15',
        'address' => 'nullable|string|max:255',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->address = $request->address;
    $user->save();

    return redirect()->route('profile')->with('success', 'Profile updated successfully!');
}
}
