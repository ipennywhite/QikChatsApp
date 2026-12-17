<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\Category;
use App\Models\User;

class ChatController extends Controller
{
    // chat index Page (with search, category filter, and sorting)
    public function index(Request $request)
    {
        $query = Chat::with('user', 'category')->latest();

        // Apply search filter
        if ($request->filled('search') && $request->search !== '') {
            $query->where('content', 'like', '%' . $request->search . '%');
        }

        // Apply category filter
        if ($request->filled('category') && $request->category !== '') {
            $query->where('category_id', $request->category);
        }

        // Apply sorting by latest or oldest
        if ($request->has('sort')) {
            $sort = $request->sort;
            if ($sort === 'oldest') {
                $query->oldest();
            } else {
                $query->latest();
            }
        }

        $chats = $query->paginate(10)->withQueryString(); // Fetch chats with related user and category, paginated
        $categories = Category::all(); // Fetch all categories
        return view('chats.index', compact('chats', 'categories'));
    }

    // Dedicated search page: combined text + user + category filters 
    public function search(Request $request)
    {
        $query = Chat::with('user', 'category')->latest();

        // Apply search filter to post content
        if ($request->filled('search') && $request->search !== '') {
            $query->where('content', 'like', '%' . $request->search . '%');
        }

        // Apply User filter to user name
        if($request->filled('user') && $request->user !== ''){
            $userIds = User::where('name','like', '%' . $request->user . '%')->pluck('id');
            $query->whereIn('user_id', $userIds);
        }

        // Apply category filter
        if ($request->filled('category') && $request->category !== '') {
            $query->where('category_id', $request->category);
        }

        // Apply sorting by latest or oldest
        if ($request->has('sort')) {
            $sort = $request->sort;
            if ($sort === 'oldest') {
                $query->oldest();
            } else {
                $query->latest();
            }
        }

        $chats = $query->paginate(10)->whitQueryString(); // Fetch chats with related user and category, paginated
        $categories = Category::all(); // Fetch all categories
        return view('chats.search', compact('chats', 'categories'));
    }   

    // chat create Page
    public function create()
    {
        // Check if the user is authenticated before allowing to create a chat
        if (!auth()->check()) {
        return redirect()->route('login');
        }
        $categories = Category::all(); // Fetch all categories for the chat creation form
        return view('chats.create', compact('categories')); 
    }

    // Store newly created chats
    public function store(Request $request)
    {
        // Check if the user is authenticated before allowing to store a chat
        if (!auth()->check()) {
        return redirect()->route('login');
        }
        // Validate the incoming request data
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'], // Category ID is required and must exist in the categories table
            'content' => ['required', 'string', 'max:1000'], // Chat content is required and must be a string with a max length of 1000 characters
            
        ]);

        // Create a new chat associated with the authenticated user
        auth()->user()->chats()->create($validated); 
        // Redirect back to the chats index with a success message
        return redirect()->route('chats.index')->with('success', 'Chat message sent successfully!'); 

    }

    // Edit chat message
    public function edit(Chat $chat)
    {
        if (!auth()->check()) {
        return redirect()->route('login');
        }
        // Retrieve the chat by its ID
        if($chat->user_id !== auth()->id()){
            abort(403); // If the authenticated user is not the owner of the chat, abort with a 403 Forbidden response
        }
        // Retrieve all categories for the edit form
        $categories = Category::all(); 
        // Pass the chat and categories to the edit view 
        return view('chats.edit', compact('chat', 'categories'));  
    }

    // update chat message
    public function update(Request $request, Chat $chat)
    {
        if (!auth()->check()) {
        return redirect()->route('login');
        }
        // Check if the authenticated user is the owner of the chat before allowing updates
        if($chat->user_id !== auth()->id()){
            abort(403); // If the authenticated user is not the owner of the chat, abort with a 403 Forbidden response
        }

        // Validate the incoming request data
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'], // Category ID is required and must exist in the categories table
            'content' => ['required', 'string', 'max:1000'], // Chat content is required and must be a string with a max length of 1000 characters
        ]);

        // Update the chat with the validated data
        $chat->update($validated);

        // Redirect back to the chats index with a success message
        return redirect()->route('chats.index')->with('success', 'Chat message updated successfully!');
    }

    // delete chat message
    public function destroy(Chat $chat)
    {
        if (!auth()->check()) {
        return redirect()->route('login');
        }
        // Check if the authenticated user is the owner of the chat before allowing deletion
        if($chat->user_id !== auth()->id()){
            abort(403); // If the authenticated user is not the owner of the chat, abort with a 403 Forbidden response
        }
        // Delete the chat from the database
        $chat->delete();
        // Redirect back to the chats index with a success message
        return redirect()->route('chats.index')->with('success', 'Chat message deleted successfully!');
    }
    public function show(Chat $chat)
    {
        $chat->load('user', 'category');
        return view('chats.show', compact('chat'));
    }
}
