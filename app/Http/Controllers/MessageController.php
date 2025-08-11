<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\JobApplication;

class MessageController extends Controller
{
    public function index()
    {
        $conversations = Message::where('sender_id', auth()->id())
            ->orWhere('receiver_id', auth()->id())
            ->with(['sender', 'receiver'])
            ->latest()
            ->get()
            ->groupBy(function ($message) {
                return $message->sender_id === auth()->id()
                    ? $message->receiver_id
                    : $message->sender_id;
            });

        return view('messages.index', compact('conversations'));
    }

    public function show($userId)
    {
        $otherUser = User::findOrFail($userId);

        $messages = Message::where(function ($query) use ($userId) {
            $query->where('sender_id', auth()->id())
                ->where('receiver_id', $userId);
        })->orWhere(function ($query) use ($userId) {
            $query->where('sender_id', $userId)
                ->where('receiver_id', auth()->id());
        })->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        Message::where('sender_id', $userId)
            ->where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('messages.show', compact('messages', 'otherUser'));
    }

    public function store(Request $request, $receiverId)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $receiverId,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Message sent successfully!');
    }

    public function sendToCandidate($applicationId)
    {
        $application = JobApplication::with('user')->findOrFail($applicationId);

        // Ensure the current user is the employer
        if ($application->jobListing->user_id !== auth()->id()) {
            abort(403);
        }

        return view('messages.send', compact('application'));
    }

  
    // public function getMessagesJson($userId)
    // {
    //     $messages = Message::where(function ($query) use ($userId) {
    //         $query->where('sender_id', auth()->id())
    //             ->where('receiver_id', $userId);
    //     })->orWhere(function ($query) use ($userId) {
    //         $query->where('sender_id', $userId)
    //             ->where('receiver_id', auth()->id());
    //     })
    //         ->orderBy('created_at', 'asc')
    //         ->get();

    //     return response()->json($messages->map(function ($msg) {
    //         return [
    //             'sender_name' => $msg->sender->name,
    //             'message' => $msg->message,
    //             'created_at' => $msg->created_at->format('Y-m-d H:i'),
    //         ];
    //     }));
    // }
}
