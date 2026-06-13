<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $featuredBirds = Product::available()->byCategory('bird')->take(4)->get();
        $featuredEggs = Product::available()->byCategory('egg')->take(4)->get();
        $otherProducts = Product::available()->whereNotIn('category', ['bird', 'egg'])->take(4)->get();
        
        return view('customer.home', compact('featuredBirds', 'featuredEggs', 'otherProducts'));
    }

    public function about()
    {
        return view('customer.about');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $recentOrders = Order::where('user_id', $user->id)->latest()->take(5)->get();
        $totalOrders = Order::where('user_id', $user->id)->count();
        
        return view('customer.dashboard', compact('recentOrders', 'totalOrders'));
    }
}