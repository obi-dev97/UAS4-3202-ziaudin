<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $rules = [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ];

        if (! auth()->check()) {
            $rules['customer_name'] = 'required|string|max:255';
        }

        $data = $request->validate($rules);

        Review::create([
            'event_id' => $event->id,
            'user_id' => auth()->id(),
            'customer_name' => auth()->user()->name ?? $data['customer_name'],
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? '',
            'status' => 'published',
        ]);

        return back()->with('success', 'Terima kasih, ulasan Anda telah tersimpan.');
    }
}
