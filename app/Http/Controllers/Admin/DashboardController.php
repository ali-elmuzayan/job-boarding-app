<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard index page.
     */
    public function index()
    {
        $notifications = Auth::user()->notifications;
        $unreadCount = $notifications->whereNull('read_at')->count();

        return view('admin.pages.dashboard.index', compact('notifications', 'unreadCount'));
    }
}
