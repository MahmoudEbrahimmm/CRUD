<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    
    public function index(){

        $posts = Post::all();
        return view('posts.index',['posts'=>$posts]);
    }

    public function show($postId){

        $posts = Post::findOrFail($postId);
        return view('posts.show',['post'=>$posts]);
    }

    public function create(){
        $users = User::all();
        
        return view('posts.create',['users'=>$users]);
    }
    public function store(){
        request()->validate([
            'title'=>['required','min:4','max:10'],
            'description'=>['required','min:10'],
            'post_creator'=>['required','exists:users,id'],
        ]);

        $data = request()->all();

        $title = request()->title;
        $description = request()->description;
        $postCreator = request()->post_creator;

         
        Post::create([
            'title'=> $title,
            'description'=> $description,
            'user_id'=> $postCreator,
        ]);
        
        return to_route('posts.index');
    }
    public function edit(Post $post){

         $users = User::all();
        return view('posts.edit',['users'=>$users,'post'=>$post]);
    }
    public function update($postId){
        
        request()->validate([
            'title'=>['required','min:4','max:10'],
            'description'=>['required','min:10'],
            'post_creator'=>['required','exists:users,id'],
        ]);

        $title = request()->title;
        $description = request()->description;
        $postCreator = request()->post_creator;

        $posts = Post::findOrFail($postId);
        $posts->update([
            'title'=>$title,
            'description'=>$description,
            'user_id'=>$postCreator,
        ]);

        return to_route('posts.show',$postId);
    }
    public function destroy($postId){
        $post = Post::findOrFail($postId);
        $post->delete();

        return to_route('posts.index');
    }
}