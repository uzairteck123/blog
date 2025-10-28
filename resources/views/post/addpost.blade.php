@extends('layouts.master')
@section('content')
<div class="add_post_heading">
    <h1 class="text-center">Add Post</h1>
</div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <form action="{{route('post.store')}}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Title</label>
                            <input type="text" name="title" class="form-control"  placeholder="title">
                            @error('title')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                            </div>
                            <div class="mb-3">
                            <label for="exampleFormControlTextarea1" class="form-label">Content</label>
                            <textarea class="form-control" name="content" placeholder="Cotnent" rows="3"></textarea>
                             @error('content')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="save_btn">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection