<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class HistoryController extends Controller
{
    public function index()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Ambil semua order milik user tersebut, urutkan dari yang paling baru
        // 'load' digunakan agar kita bisa mengambil data detailnya juga
        $orders = $user->orders()->with('orderDetails.product')->latest()->get();

        // Kirim data orders ke view
        return view('history.index', compact('orders'));
    }
}