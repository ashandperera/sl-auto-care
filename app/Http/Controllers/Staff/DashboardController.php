<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('staff-portal.dashboard', [
            'noindex' => true,
            'metaTitle' => 'Staff dashboard',
            'user' => $user,
        ]);
    }
}
