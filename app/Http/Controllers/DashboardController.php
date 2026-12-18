<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $totalScans = $user->scans()->count();
        $scanObat = $user->scans()->where('type', 'obat')->count();
        $scanLuka = $user->scans()->where('type', 'luka')->count();
        $chatCount = Chat::where('user_id', $user->id)->count();
        $recentScans = $user->scans()->latest()->take(3)->get();
        $latestScan = $recentScans->first();

        return view('dashboard', compact('totalScans', 'scanObat', 'scanLuka', 'chatCount', 'recentScans', 'latestScan'));
    }
}
