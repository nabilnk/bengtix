<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class HistoriesController extends Controller
{
    public function index()
    {
        $histories = Order::latest('order_date')->get();

        return view('admin.history.index', compact('histories'));
    }

    public function show(string $id)
    {
        $order = Order::findOrFail($id);

        return view('admin.history.show', compact('order'));
    }
}