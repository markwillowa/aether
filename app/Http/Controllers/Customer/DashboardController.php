<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $licenses = $user->licenses()
            ->with(['theme', 'orderItem.order'])
            ->latest('purchased_at')
            ->get();

        $orders = $user->orders()
            ->with(['items.theme', 'payments'])
            ->latest('id')
            ->get();

        $downloads = $user->downloadLogs()
            ->with(['theme', 'license'])
            ->latest('downloaded_at')
            ->take(25)
            ->get();

        return view('customer.dashboard', [
            'user' => $user,
            'licenses' => $licenses,
            'orders' => $orders,
            'downloads' => $downloads,
        ]);
    }
}
