<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = Feedback::with('user')->latest()->get();
        return view('admin.feedback.index', compact('feedbacks'));
    }

    public function markRead(Feedback $feedback)
    {
        $feedback->update(['is_read' => true]);
        return back()->with('success', 'Masukan ditandai sudah dibaca.');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();
        return back()->with('success', 'Kritik & saran berhasil dihapus.');
    }
}
