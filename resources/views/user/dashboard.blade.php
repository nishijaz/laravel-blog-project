


@extends('layouts.app') {{-- Breeze default layout --}}
<script>
    function showSection(sectionId) {
        // Hide all sections
        document.getElementById('blogList').classList.add('hidden');
        document.getElementById('blogcreation').classList.add('hidden');

        // Show the selected section
        document.getElementById(sectionId).classList.remove('hidden');
    }
</script>

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow-xl rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Welcome, {{ Auth::user()->name }} </h2>
        
        <p class="text-gray-600 mb-6">Dashboard</p>

        

        <ul class="list-disc list-inside text-gray-700 space-y-2">
            <li class="cursor-pointer text-blue-600 hover:underline" onclick="showSection('blogList')">Blog List</li>
            <li class="cursor-pointer text-blue-600 hover:underline" onclick="showSection('blogcreation')">Create New Blog</li>
        </ul>

        <!-- Blog List Table -->
        <div id="blogList" class="mt-6 hidden">
            <h3 class="text-xl font-semibold mb-4">Your Blogs</h3>
            <table class="min-w-full bg-white border">
                <thead>
                    <tr>
                        <th class="px-4 py-2 border">Title</th>
                        <th class="px-4 py-2 border">Content</th>
                        <th class="px-4 py-2 border">Image</th>
                        <th class="px-4 py-2 border">Status</th>
                        <th class="px-4 py-2 border">Action</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach(auth()->user()?->blogs ?? [] as $blog)
                        <tr>
                            <td class="px-4 py-2 border">{{ $blog->title }}</td>
                            <td class="px-4 py-2 border">{{ Str::limit($blog->content, 550) }}</td>
                            <td class="px-4 py-2 border">
                                @if($blog->image)
                                    <img src="{{ asset('storage/app/public/blog' . $blog->image) }}" alt="{{ $blog->title }}" class="h-16 w-auto object-cover">
                                @else
                                    No Image
                                @endif
                            </td>
                            <td class="px-4 py-2 border capitalize">
                                    {{ $blog->status ?? 'N/A' }}
                                </td>
                            <td class="px-4 py-2 border">
                                    @if(in_array($blog->status, ['pending', 'rejected']))
                                        <a href="{{ route('user.blogs.edit', $blog->id) }}" class="text-blue-600 hover:underline mr-2">Edit</a>
                                        
                                        <form action="{{ route('user.blogs.destroy', $blog->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 italic">No actions</span>
                                    @endif
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Blog creation Table -->
    <div id="blogcreation" class="mt-6 hidden">
        <h3 class="text-xl font-semibold mb-4">Create New Blog</h3>
    <form action="{{ route('user.blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Blog Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Blog Content</label>
            <textarea name="content" class="form-control" rows="5" required></textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Blog Image (jpg/png/jpeg/gif, max 1MB)</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-primary">Create Blog</button>
    </form>
    </div>

        <div class="mt-8">
            <a href="{{ route('profile.edit') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Edit Profile
            </a>
        </div>
    </div>
</div>
@endsection