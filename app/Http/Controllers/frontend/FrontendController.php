<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use App\Models\Comment;

class FrontendController extends Controller
{
    public function homepage(){
        return view('frontend.homepage');
    }// End Method

    public function BlogDeatils($slug){
        $post = BlogPost::where('post_slug', $slug)->firstOrFail();
        $rposts = BlogPost::Latest()->limit(3)->get();
        return view('frontend.blog.post_details', compact('post', 'rposts')); 

    }//End Method

    public function StoreComment(Request $request){
        $comment = new Comment();
        $comment->post_id = $request->post_id;
        $comment->user_name = $request->user_name;
        $comment->user_email = $request->user_email;
        $comment->comment = $request->comment;
        $comment->save();

        $notification = [
            'message' => 'Comment Posted Succussfully!',
            'alert-type' => 'success'
        ];

        return redirect()->back()->with($notification);

    } //End Comment
}
