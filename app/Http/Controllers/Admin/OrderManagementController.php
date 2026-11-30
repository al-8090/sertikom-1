<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'ticket', 'payment', 'eTicket'])->latest();

        if ($request->filled('status')) {
            $query->where('approval_status', $request->status);
        }

        $orders = $query->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'ticket', 'payment', 'eTicket']);
        return view('admin.orders.show', compact('order'));
    }

    public function approve(Order $order)
    {
        $order->update([
            'approval_status' => 'approved',
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Pengajuan paket sekolah berhasil disetujui. Pelanggan kini dapat melakukan pembayaran.');
    }

    public function reject(Request $request, Order $order)
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:255'],
        ]);

        $order->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Pengajuan paket sekolah telah ditolak.');
    }

    public function verifyTicket(Request $request)
    {
        $request->validate([
            'ticket_code' => ['required', 'string'],
        ]);

        $eTicket = ETicket::with(['order.user', 'order.ticket'])
            ->where('ticket_code', trim($request->ticket_code))
            ->first();

        if (!$eTicket) {
            return back()->with('error', 'Kode E-Ticket tidak ditemukan.');
        }

        if ($eTicket->is_used) {
            return back()->with('error', 'E-Ticket ini SUDAH PERNAH DIGUNAKAN sebelumnya.');
        }

        $eTicket->update(['is_used' => true]);

        return back()->with('success', "E-Ticket VALID! Pengunjung: {$eTicket->order->user->name} ({$eTicket->order->quantity} orang - {$eTicket->order->ticket->name}).");
    }
}
