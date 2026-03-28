<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('dashboard', [
            'storageUsed'      => '0 GB',
            'storageAvailable' => '10 GB',
            'storageTotal'     => '10 GB',
            'storagePercent'   => 0,
            'totalFiles'       => 0,
            'totalFolders'     => 0,
            'totalShared'      => 0,
            'totalTrash'       => 0,
            'recentFiles'      => collect([]),
        ]);
    }
}
