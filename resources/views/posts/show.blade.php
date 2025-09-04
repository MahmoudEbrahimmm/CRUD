@extends('layouts.app')
@section('title')
Post Show
@endsection
@section('content')
    <div class="container mt-4">
        <div class="card">
            <h6 class="card-header">Post info</h6>
            <div class="card-body">
                <h5 class="card-title">Title: {{$post->title}} </h5>
                <p class="card-text">Description: {{$post->description}}</p>
            </div>
        </div>
        <div class="card mt-4">
            <h6 class="card-header">Post Creator info</h6>
            <div class="card-body">
                <h5 class="card-title">Name: {{$post->user ? $post->user->name : 'not found'}}</h5>
                <p class="card-text">E-mail: {{$post->user ? $post->user->email : 'not found'}}</p>
                <p class="card-text">Created at: {{$post->created_at}}</p>
            </div>
        </div>
    </div>


@endsection