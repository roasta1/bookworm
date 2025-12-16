<?php

namespace App\Http\Controllers;

use App\Models\Card; // ✅ Обязательно!
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $cards = Card::where('status', 'pending')->get();
        return view('admin.cards', compact('cards'));
    }

    public function approve(Card $card)
    {
        $card->update(['status' => 'approved']);
        return back()->with('success', 'Карточка опубликована.');
    }

    public function reject(Card $card, Request $request)
    {
        $request->validate(['reason' => 'required|string']);
        $card->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason,
        ]);
        return back()->with('success', 'Карточка отклонена.');
    }
}