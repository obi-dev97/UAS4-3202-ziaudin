<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Review;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function show(Event $event)
    {
        // Mengambil daftar kategori untuk keperluan menu footer
        $categories = Category::all();
        $reviews = $event->reviews()->where('status', 'published')->latest()->take(3)->get();
        $averageRating = $event->reviews()->where('status', 'published')->avg('rating') ?: 0;
        $reviewCount = $event->reviews()->where('status', 'published')->count();

        return view('event-detail', compact('categories', 'event', 'reviews', 'averageRating', 'reviewCount'));
    }

    public function checkout(Event $event = null)
    {
        return view('checkout', compact('event'));
    }

    public function ticket()
    {
        return view('ticket');
    }
}
