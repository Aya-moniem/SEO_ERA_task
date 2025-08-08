<?php

namespace App\Http\Controllers\AdminDashboard;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
    $usersCount     = User::count();
    $admincount     = User::where('role', 'admin')->count();
    $postsCount     = Post::count();
    $newPostsToday  = Post::whereDate('created_at', today())->count();
    $recentPosts    = Post::latest()->take(5)->get();

        return view('Dashboard.home', compact(
          'usersCount', 
         'postsCount', 
                    'recentPosts',
                    'newPostsToday',
                    'admincount'));
    }
}
