<?php

namespace App\Http\Controllers;

use App\Models\Card; // ✅ Обязательно!
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index()
    {
        $cards = Card::where('user_id', auth()->id())
            ->whereIn('status', ['approved', 'rejected', 'archived'])
            ->get();

        return view('cards.index', compact('cards'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'author' => 'required|string',
            'title' => 'required|string',
            'type' => 'required|in:share,want',
        ]);

        Card::create([
            'user_id' => auth()->id(),
            'author' => $request->author,
            'title' => $request->title,
            'type' => $request->type,
            'status' => 'pending',
        ]);

        return redirect()->route('cards.index')->with('success', 'Карточка отправлена на модерацию.');
    }

    public function create()
{
    return view('cards.create');
}

    public function destroy(Card $card)
    {
        $this->authorize('delete', $card);
        $card->update(['status' => 'archived']);
        return back()->with('success', 'Карточка архивирована.');
    }

    public function archive(Card $card)
    {
        $card->update(['status' => 'archived']);
        return back()->with('success', 'Карточка перемещена в архив.');
    }
}