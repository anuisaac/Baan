<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function create() {

        // Pass the model class when no record exists yet
        Gate::authorize('create', Post::class);

        return view('post');
    }

    public function index() {

        $posts = Post::latest()->paginate(12);
        return view('home', compact('posts'));
    }

    public function store( Request $request ) {

        $title = $request->title;
        $content = $request->content;
        
        //validation code 

        $validated = $request->validate([
        'title' => 'required|string|min:3|max:255',
        'content' => 'required|string|min:10',
    ]);
        $post = $request->user()->posts()->create($validated);
        return redirect('/')->with( 'success', 'New post created.' ); 

    }

    public function show( $id ) {

        $post = Post::findOrFail( $id );
        return view('post_view', compact('post') );

    }

    public function edit( Request $request, $post ) {
        
        $post = Post::findOrFail( $post );
        if(!$post)
        {
            echo "hi";
        }
        //dd( $post );
        return view('post_update', compact('post'));
    }
        public function update( Request $request, Post $post ) {
                       
            // Automatically resolves PostPolicy@update with ($user, $post)
            Gate::authorize('update', $post);

            $validated = $request->validate([
                'title' => 'required|string|min:3|max:255',
                'content' => 'required|string|min:10',
            ]);

            $post->update($validated);
            return back()->with('success', 'Post updated.');

        }

        public function delete($id ) {

            Gate::authorize('delete', $post);
            $post = Post::findorFail( $id );
            $post->delete();
            return back();
        }
    }

