<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Quote;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $total_quote = Quote::count();
        $total_category = Category::count();
        $total_theme = Theme::count();
        $total_users = User::count();
        $total_app_users = User::where('role','user')->count();

        $dashboardInfo = [
            'total_quote' => $total_quote,
            'total_category' => $total_category,
            'total_theme' => $total_theme,
            'total_users' => $total_users,
            'total_app_users' => $total_app_users,
            'total_today_quote' => Quote::whereDate('created_at', today())->count(),
        ];

        $recentQuotes = Quote::with(['category'])->latest()->take(5)->get();
        return view('backend.layout.dashboard',compact('dashboardInfo','recentQuotes'));
    }

    public function editProfile()
    {
        return view('backend.layout.setting.profile');
    }
}
