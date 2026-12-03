<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class BlogPostController extends Controller
{
    public function AddPost(){
        return view('backend.blog.add_post');

    }// End Method

    public function StorePost(Request $request){
        //409*368
        $file = $request->file('post_photo');
        $imageName = 'post_'.hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
        $manager = new ImageManager(new Driver());
        $img = $manager->read($file);
        $img = $img->resize(409,369);
        $img = $img->tojpeg(80)->save(base_path('public/uploads/blog/'.$imageName));
        $imagePath = 'uploads/blog/'.$imageName;

        $post = new BlogPost();
        $post->user_id = Auth::user()->id;
        $post->post_title = $request->post_title;
        $post->post_slug = Strtolower(str_replace(' ','-',$request->post_title));
        $post->post_photo = $imagePath;
        $post->post_tags = $request->post_tags;
        $post->post_description = $request->post_description;
        $post->save();

           $notification = [
            'message' => 'BlogPost posted Succussfully!',
            'alert-type' => 'success'
        ];
        return redirect()->route('all.posts')->with($notification);
    } // End Method

    public function AllPosts(){
        $posts = BlogPost::Latest()->get();
        return view('backend.blog.all_posts', compact('posts'));
    }// End Method

    public function EditPost($id){
        $post = BlogPost::findOrFail($id);
        return view('backend.blog.edit_post', compact('post'));

    }// End Method

    public function UpdatePost(Request $request){
        if($request->hasFile('post_photo')){
            $oldPostPhoto = BlogPost::find($request->id);
            unlink($oldPostPhoto->post_photo);

            $file = $request->file('post_photo');
            $imageName = 'post_'.hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
            $manager = new ImageManager(new Driver());
            $img = $manager->read($file);
            $img = $img->resize(409,369);
            $img = $img->tojpeg(80)->save(base_path('public/uploads/blog/'.$imageName));
            $imagePath = 'uploads/blog/'.$imageName;

            $post = BlogPost::find($request->id);
            $post->user_id = Auth::user()->id;
            $post->post_title = $request->post_title;
            $post->post_slug = Strtolower(str_replace(' ','-',$request->post_title));
            $post->post_photo = $imagePath;
            $post->post_tags = $request->post_tags;
            $post->post_description = $request->post_description;
            $post->save();

           $notification = [
            'message' => 'BlogPost Updated Succussfully!',
            'alert-type' => 'info'
        ];
        return redirect()->route('all.posts')->with($notification);
        }
    }// End Method

    public function DeletePost($id){
            $oldPostPhoto = BlogPost::find($id);
            unlink($oldPostPhoto->post_photo);
            BlogPost::findOrFail($id)->delete();

            $notification = [
            'message' => 'BlogPost Deleted Succussfully!',
            'alert-type' => 'info'
        ];

        return redirect()->back()->with($notification);

    }// End Method
}
