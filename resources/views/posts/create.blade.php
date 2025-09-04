@extends('layouts.app')
@section('title')
    Create Post
@endsection
@section('content')

    @if ($errors->any())
        <div class="alert alert-danger mt-3 col-md-10 m-auto">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="container mt-5">
        <form method="POST" action="{{route('posts.store')}}">
            @csrf 
            <div class="mb-3">
                <label for="" class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{old('title')}}">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Description</label>
                <textarea name="description" rows="3" class="form-control">{{old('description')}}</textarea>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Post Creator</label>
                <select name="post_creator" class="form-control">
                    @foreach ($users as $user)
                    <option value="{{$user->id}}">{{$user->name}}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-success">Create Post</button>
        </form>
    </div>
@endsection
