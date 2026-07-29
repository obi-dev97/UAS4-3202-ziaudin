<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('partner_id', Auth::guard('partner')->id())
            ->latest()
            ->paginate(10);

        return view('partner.events.index', compact('events'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('partner.events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:1',
            'poster' => 'nullable|image|max:2048',
        ]);

        $data['partner_id'] = Auth::guard('partner')->id();

        if ($request->hasFile('poster')) {
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        Event::create($data);

        return redirect()->route('partner.events.index')->with('success', 'Event partner berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        $event = Event::where('partner_id', Auth::guard('partner')->id())
            ->findOrFail($event->id);

        $categories = Category::all();
        return view('partner.events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $event = Event::where('partner_id', Auth::guard('partner')->id())
            ->findOrFail($event->id);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:1',
            'poster' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            if ($event->poster_path) {
                Storage::disk('public')->delete($event->poster_path);
            }
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        $event->update($data);

        return redirect()->route('partner.events.index')->with('success', 'Event partner berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $event = Event::where('partner_id', Auth::guard('partner')->id())
            ->findOrFail($event->id);

        if ($event->poster_path) {
            Storage::disk('public')->delete($event->poster_path);
        }

        $event->delete();

        return redirect()->route('partner.events.index')->with('success', 'Event partner berhasil dihapus.');
    }
}
