<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravolt\Avatar\Facade as Avatar;

class AdminController extends Controller
{
    use AuthorizesRequests;

    public function adminDashboard()
    {
        $this->authorize('dashboard.show');

        return Inertia::render('Admin/Index', [
            'today' => Order::whereDate('created_at', today())->sum('total'),
            'month' => Order::whereMonth('created_at', now()->month)->sum('total'),
            'year' => Order::whereYear('created_at', now()->year)->sum('total'),
        ]);
    }

    // push notification
    public function notifications()
    {
        $user = auth()->user();
        $user->unreadNotifications->markAsRead();

        return inertia('Admin/Notifications/NotificationsPage', [
            'notifications' => $user->notifications()->latest()->get()
        ]);
    }
}
