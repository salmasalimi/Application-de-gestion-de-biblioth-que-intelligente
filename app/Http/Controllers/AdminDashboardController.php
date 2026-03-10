<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Livre;
use App\Models\Emprunt;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalLivres = Livre::count();
        $totalEmprunts = Emprunt::count();

        return view('admin.dashboard', compact('totalUsers', 'totalLivres', 'totalEmprunts'));
    }
}
