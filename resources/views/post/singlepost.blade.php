@extends('layouts.master')
@section('content')
<div class="container mt-5">
    {{-- Success or Error Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Post Details</h4>
            <a href="{{ route('allpost') }}" class="btn btn-light btn-sm">← Back</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tr>
                    <th width="200">ID</th>
                    <td>{{ $post->id }}</td>
                </tr>
                <tr>
                    <th>Title</th>
                    <td>{{ $post->title }}</td>
                </tr>
                <tr>
                    <th>Content</th>
                    <td>{{ $post->content }}</td>
                </tr>
                <tr>
                    <th>Author</th>
                    <td>{{ $post->author->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Created At</th>
                    <td>{{ $post->created_at->format('d M Y h:i A') }}</td>
                </tr>
                <tr>
                    <th>Updated At</th>
                    <td>{{ $post->updated_at->format('d M Y h:i A') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
