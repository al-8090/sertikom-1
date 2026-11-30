<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class HomeController extends Controller
{
    public function index()
    {
        $generalTickets = Ticket::where('category', 'general')
            ->where('is_active', true)
            ->get();

        $schoolPackages = Ticket::where('category', 'school')
            ->where('is_active', true)
            ->get();

        return view('home', compact('generalTickets', 'schoolPackages'));
    }
}
