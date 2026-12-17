<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\Comment;

class CommentController extends Controller
{
    
    // Store a new comment on a chat
    public function store(Request $request, Chat $chat)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:500'],
        ]);

        $chat->comments()->create([
            'user_id' => auth()->id(),
            'body' => $validated['body'],
        ]);

        return redirect()->route('chats.show', $chat->id)->with('success', 'Reply posted successfully!');
    }

    // Show edit form for a comment
    public function edit(Comment $comment)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($comment->user_id !== auth()->id()) {
            abort(403);
        }

        return view('comments.edit', compact('comment'));
    }

    // Update an existing comment
    public function update(Request $request, Comment $comment)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($comment->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:500'],
        ]);

        $comment->update($validated);

        return redirect()->route('chats.show', $comment->chat_id)->with('success', 'Reply updated successfully!');
    }

    // Delete a comment
    public function destroy(Comment $comment)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($comment->user_id !== auth()->id()) {
            abort(403);
        }

        $chatId = $comment->chat_id;
        $comment->delete();

        return redirect()->route('chats.show', $chatId)->with('success', 'Reply deleted successfully!');
    }
}
