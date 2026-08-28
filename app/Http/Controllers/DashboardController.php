<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalDocuments = $user->documents()->count();
        $totalRpp       = $user->documents()->where('type', 'rpp')->count();
        $totalModulAjar = $user->documents()->where('type', 'modul_ajar')->count();

        $documents = $user->documents()
            ->latest()
            ->paginate(10);

        return view('dashboard', compact(
            'totalDocuments',
            'totalRpp',
            'totalModulAjar',
            'documents'
        ));
    }
}
