@extends('layouts.master')

@section('content')
<div class="add_post_heading">
    <h1 class="text-center">Edit Post</h1>
</div>

<div class="container">

    {{-- Show error message if exists --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Show validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            {{-- Update route with PUT method --}}
            <form action="{{ route('post.update', $post->id) }}" method="POST">
                @csrf
                {{-- Title --}}
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input 
                        type="text" 
                        name="title" 
                        id="title" 
                        class="form-control" 
                        value="{{ old('title', $post->title) }}" 
                        placeholder="Title"
                    >
                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Content --}}
                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea 
                        class="form-control" 
                        name="content" 
                        id="content" 
                        placeholder="Content" 
                        rows="3"
                    >{{ old('content', $post->content) }}</textarea>
                    @error('content')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Author (read-only) --}}
                <div class="mb-3">
                    <label for="author" class="form-label">Author</label>
                    <input 
                        type="text" 
                        name="author" 
                        id="author" 
                        class="form-control" 
                        value="{{ old('author', $post->author->name ?? 'Unknown Author') }}" 
                        placeholder="Author Name" 
                        readonly
                    >
                </div>

                {{-- Save button --}}
                <div class="save_btn">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
