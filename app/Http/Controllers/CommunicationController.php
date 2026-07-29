<?php

namespace App\Http\Controllers;

use App\Models\Communication;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunicationController extends Controller
{
    public function index(): View
    {
        return view('komunikasi', [
            'items' => Item::query()->orderBy('name')->get(),
            'messages' => Communication::query()->with('item')->latest()->paginate(15),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Communication::query()->create($request->validate([
            'item_id' => ['nullable', 'exists:items,id'],
            'type' => ['required', 'in:notification,message'],
            'subject' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string'],
            'recipient' => ['nullable', 'string', 'max:120'],
        ]));

        return back()->with('status', 'Pesan berhasil dikirim ke kanal komunikasi.');
    }

    public function markRead(Communication $communication): RedirectResponse
    {
        $communication->update(['read_at' => now()]);

        return back()->with('status', 'Pesan ditandai sudah dibaca.');
    }
}
