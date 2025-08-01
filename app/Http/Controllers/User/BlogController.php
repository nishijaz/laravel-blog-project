<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog; 

class BlogController extends Controller
{
    public function index() {
    return view('user.dashboard');
}
    public function create() {
        return view('user.createBlog');
    }

    public function edit($id) {
        return view('user.editBlog', ['id' => $id]);
    }

    public function list() {
        return view('user.blogList');
    }




public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:1024', // max 1MB
    ]);

    $path = $request->file('image')->store('blogs', 'public');

    Blog::create([
        'user_id' => auth()->id(),
        'title' => $request->title,
        'content' => $request->content,
        'image' => $path,
        'status' => 'pending',
    ]);

    return redirect()->route('user.blogs')->with('success', 'Blog created successfully!');
}


}
