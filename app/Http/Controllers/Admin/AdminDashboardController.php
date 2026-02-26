<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

         $results = Candidate::withCount('votes')->get();

        return view('admin.dashboard', compact('results'));
    }
}