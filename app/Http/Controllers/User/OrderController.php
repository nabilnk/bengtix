<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DetailOrder;
use App\Models\Order;
use App\Models\Tiket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // Riwayat pembelian pengguna
    public function index()
    {
        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->with('event')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Detail pemesanan
    public function show(Order $order)
    {
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403
        );

        $order->load('detailOrders.tiket', 'event');

        return view('orders.show', compact('order'));
    }

    // Menyimpan pemesanan melalui AJAX
    public function store(Request $request)
    {
        $data = $request->validate([
            'event_id' => 'required|exists:events,id',
            'items' => 'required|array|min:1',
            'items.*.tiket_id' => 'required|integer|distinct|exists:tikets,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        $order = DB::transaction(function () use ($data, $user) {

            $total = 0;
            $lines = [];

            // Validasi stok dan menghitung total
            foreach ($data['items'] as $it) {

                $t = Tiket::where('event_id', $data['event_id'])
                    ->lockForUpdate()
                    ->find($it['tiket_id']);

                if (!$t) {
                    throw ValidationException::withMessages([
                        'items' => 'Tiket tidak sesuai dengan event.',
                    ]);
                }

                if ($t->stok < $it['jumlah']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok tidak cukup untuk tipe: {$t->tipe}",
                    ]);
                }

                $subtotal = ($t->harga ?? 0) * $it['jumlah'];

                $total += $subtotal;

                $lines[] = [
                    'tiket' => $t,
                    'jumlah' => $it['jumlah'],
                    'subtotal' => $subtotal,
                ];
            }

            // Membuat order
            $order = Order::create([
                'user_id' => $user->id,
                'event_id' => $data['event_id'],
                'order_date' => Carbon::now(),
                'total_harga' => $total,
            ]);

            // Membuat detail order dan mengurangi stok
            foreach ($lines as $line) {

                $t = $line['tiket'];

                DetailOrder::create([
                    'order_id' => $order->id,
                    'tiket_id' => $t->id,
                    'jumlah' => $line['jumlah'],
                    'subtotal_harga' => $line['subtotal'],
                ]);

                $t->decrement('stok', $line['jumlah']);
            }

            return $order;
        });

        session()->flash('success', 'Pesanan berhasil dibuat.');

        return response()->json([
            'ok' => true,
            'order_id' => $order->id,
            'redirect' => route('orders.index'),
        ]);
    }
}