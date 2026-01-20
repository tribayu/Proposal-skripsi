<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class DataLogController extends Controller
{
    public function index(Request $request) {
    $query = Comment::query();

    if ($request->filled('sentiment') && $request->sentiment !== 'All') {
        $query->where('sentiment_label', $request->sentiment);
    }
    if ($request->filled('topic') && $request->topic !== 'All') {
        $query->where('topic_label', $request->topic);
    }
    if ($request->filled('source') && $request->source !== 'All') {
        $query->where('source', $request->source);
    }

    // TAMBAHKAN withQueryString() di sini
    $comments = $query->latest()->paginate(10)->withQueryString();

    return view('data-logs', compact('comments'));
}
}
