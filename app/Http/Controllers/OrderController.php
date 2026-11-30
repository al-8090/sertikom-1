<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    // Riwayat pesanan milik pelanggan (Optimasi N+1 dengan Eager Loading)
    public function index()
    {
        $orders = Order::with(['ticket', 'payment', 'eTicket'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('dashboard', compact('orders'));
    }

    // Form pemesanan tiket umum / pengajuan paket sekolah
    public function create(Ticket $ticket)
    {
        abort_if(!$ticket->is_active, 404);

        return view('orders.create', compact('ticket'));
    }

    // Simpan pesanan / pengajuan & hitung total di server
    public function store(Request $request, Ticket $ticket)
    {
        abort_if(!$ticket->is_active, 404);

        $isSchool = $ticket->category === 'school';

        $rules = [
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:' . $ticket->min_participants],
            'notes' => ['nullable', 'string', 'max:500'],
        ];

        if ($isSchool) {
            $rules['school_name'] = ['required', 'string', 'max:150'];
            $rules['pic_name'] = ['required', 'string', 'max:100'];
            $rules['pic_phone'] = ['required', 'string', 'max:20'];
        }

        $validated = $request->validate($rules);

        // Wajib hitung total harga di server
        $totalAmount = $ticket->price * $validated['quantity'];

        $order = Order::create([
            'order_code' => 'NPR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'user_id' => Auth::id(),
            'ticket_id' => $ticket->id,
            'visit_date' => $validated['visit_date'],
            'quantity' => $validated['quantity'],
            'total_amount' => $totalAmount,
            'school_name' => $validated['school_name'] ?? null,
            'pic_name' => $validated['pic_name'] ?? null,
            'pic_phone' => $validated['pic_phone'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'approval_status' => $isSchool ? 'pending_approval' : 'approved',
            'payment_status' => 'unpaid',
        ]);

        $message = $isSchool
            ? 'Pengajuan paket sekolah berhasil dikirim! Silakan tunggu persetujuan Admin sebelum melakukan pembayaran.'
            : 'Pesanan berhasil dibuat! Silakan lanjutkan ke pembayaran.';

        return redirect()->route('orders.show', $order)->with('success', $message);
    }

    // Detail pesanan & tombol bayar
    public function show(Order $order)
    {
        // Otorisasi: pelanggan hanya bisa melihat pesanannya sendiri
        abort_if($order->user_id !== Auth::id(), 403);

        $order->load(['ticket', 'payment', 'eTicket']);

        return view('orders.show', compact('order'));
    }

    // Generate Midtrans Snap Token (hanya jika sudah approved & belum lunas)
    public function pay(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        if ($order->approval_status !== 'approved') {
            return back()->with('error', 'Pesanan belum disetujui oleh Admin.');
        }

        if ($order->payment_status === 'paid') {
            return back()->with('info', 'Pesanan ini sudah lunas.');
        }

        // Jika sudah ada Snap Token yang masih pending, pakai ulang
        if ($order->payment && $order->payment->snap_token && $order->payment->transaction_status === 'pending') {
            return response()->json(['snap_token' => $order->payment->snap_token]);
        }

        $midtransOrderId = $order->order_code . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => $order->pic_phone ?? Auth::user()->phone ?? '08123456789',
            ],
            'item_details' => [
                [
                    'id' => 'TICKET-' . $order->ticket_id,
                    'price' => (int) $order->ticket->price,
                    'quantity' => $order->quantity,
                    'name' => Str::limit($order->ticket->name, 45),
                ],
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'midtrans_order_id' => $midtransOrderId,
                'snap_token' => $snapToken,
                'transaction_status' => 'pending',
                'gross_amount' => $order->total_amount,
            ]
        );

        return response()->json(['snap_token' => $snapToken]);
    }
}
