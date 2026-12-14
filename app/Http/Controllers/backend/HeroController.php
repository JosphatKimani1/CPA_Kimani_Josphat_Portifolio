<?php

// namespace App\Http\Controllers\backend;

// use App\Http\Controllers\Controller;
// use App\Models\Hero;
// use Carbon\Carbon;
// use Illuminate\Http\Request;
// use Intervention\Image\Drivers\Gd\Driver;
// use Intervention\Image\ImageManager;

// // class HeroController extends Controller
// // {
// //     public function HeroSection(){
// //         $hero = Hero::find(1);
// //         return view('backend.hero.hero_section', compact('hero'));

// //     }// End Method

//     public function UpdateHeroSection(Request $request){
//         if($request->hasFile('photo')){
//             $photoOld = Hero::find(1);
//             unlink($photoOld->photo);
//             $file = $request->file('photo');
//             $imageName = 'Hero-'.hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
//             $manager = new ImageManager(new Driver());
//             $img = $manager->read($file);
//             $img = $img->resize(437,475);
//             // $img = $img->tojpeg(80)->save(base_path('public/uploads/hero/'.$imageName));
//             $img->toJpeg(80)->save(public_path('uploads/hero/'.$imageName));
//             $imagePath = 'uploads/hero/'.$imageName;


//             Hero::find(1)->update([
//                 'name' => $request->name,
//                 'profession' => $request->profession,
//                 'short_description' => $request->short_description,
//                 'photo' => $imagePath,
//                 'twitter_url' => $request->twitter_url,
//                 'youtube_url' => $request->youtube_url,
//                 'linkedin_url' => $request->linkedin_url,
//                 'github_url' => $request->github_url,
//                 'YOE' => $request->YOE,
//                 'PC' => $request->PC,
//                 'HC' => $request->HC,
//                 'updated_at' => Carbon::now()



//             ]);

//               $notification = [
//             'message' => 'Hero Section Updated with photo Succussfully!',
//             'alert-type' => 'success'
//             ];

//             if(!$request->hasFile('resume')){
//                 return redirect()->back()->with($notification);

//             } 
            
//             }elseif($request->hasFile('resume')){
//                 $oldResume = Hero::find(1);
//                 unlink($oldResume->resume);
//                 $resume = $request->file('resume');
//                 $resumeNewName = 'Resume_'.hexdec(uniqid()).'.'.$resume->getClientOriginalExtension();
//                 $resume->move(public_path('uploads/resume'), $resumeNewName);
//                 $resumePath = 'uploads/resume/'.$resumeNewName;

//                 Hero::find(1)->update([
//                 'name' => $request->name,
//                 'profession' => $request->profession,
//                 'short_description' => $request->short_description,
//                 'resume' => $resumePath,
//                 'twitter_url' => $request->twitter_url,
//                 'youtube_url' => $request->youtube_url,
//                 'linkedin_url' => $request->linkedin_url,
//                 'github_url' => $request->github_url,
//                 'YOE' => $request->YOE,
//                 'PC' => $request->PC,
//                 'HC' => $request->HC,
//                 'updated_at' => Carbon::now()

//             ]);

//               $notification = [
//             'message' => 'Hero Section Updated with Resume Succussfully!',
//             'alert-type' => 'success'
//             ];

//             return redirect()->back()->with($notification);

//             }

//             Hero::find(1)->update([
//                 'name' => $request->name,
//                 'profession' => $request->profession,
//                 'short_description' => $request->short_description,
//                 'twitter_url' => $request->twitter_url,
//                 'youtube_url' => $request->youtube_url,
//                 'linkedin_url' => $request->linkedin_url,
//                 'github_url' => $request->github_url,
//                 'YOE' => $request->YOE,
//                 'PC' => $request->PC,
//                 'HC' => $request->HC,
//                 'updated_at' => Carbon::now()

//             ]);

//         $notification = [
//             'message' => 'Hero Section Updated without photo or Resume Succussfully!',
//             'alert-type' => 'success'

//             ];

//             return redirect()->back()->with($notification);

//      }//End Method
// }

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class HeroController extends Controller
{
    public function HeroSection()
    {
        $hero = Hero::find(1);
        return view('backend.hero.hero_section', compact('hero'));
    }

    public function UpdateHeroSection(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'profession' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'YOE' => ['nullable', 'string', 'max:50'],
            'PC' => ['nullable', 'string', 'max:50'],
            'HC' => ['nullable', 'string', 'max:50'],
        ]);

        $hero = Hero::findOrFail(1);

        $data = [
            'name' => $request->name,
            'profession' => $request->profession,
            'short_description' => $request->short_description,
            'twitter_url' => $request->twitter_url,
            'youtube_url' => $request->youtube_url,
            'linkedin_url' => $request->linkedin_url,
            'github_url' => $request->github_url,
            'YOE' => $request->YOE,
            'PC' => $request->PC,
            'HC' => $request->HC,
        ];

        $updatedParts = [];

        if ($request->hasFile('photo')) {
            if ($hero->photo) {
                $oldPhotoPath = public_path($hero->photo);
                if (File::exists($oldPhotoPath)) {
                    File::delete($oldPhotoPath);
                }
            }

            $file = $request->file('photo');
            $imageName = 'Hero-' . hexdec(uniqid()) . '.' . $file->getClientOriginalExtension();
            $photoDir = public_path('uploads/hero');

            if (!File::isDirectory($photoDir)) {
                File::makeDirectory($photoDir, 0755, true);
            }

            $manager = new ImageManager(new Driver());
            $img = $manager->read($file);
            $img = $img->resize(437, 475);
            $img->toJpeg(80)->save($photoDir . DIRECTORY_SEPARATOR . $imageName);

            $data['photo'] = 'uploads/hero/' . $imageName;
            $updatedParts[] = 'photo';
        }

        if ($request->hasFile('resume')) {
            if ($hero->resume) {
                $oldResumePath = public_path($hero->resume);
                if (File::exists($oldResumePath)) {
                    File::delete($oldResumePath);
                }
            }

            $resume = $request->file('resume');
            $resumeNewName = 'Resume_' . hexdec(uniqid()) . '.' . $resume->getClientOriginalExtension();
            $resumeDir = public_path('uploads/resume');

            if (!File::isDirectory($resumeDir)) {
                File::makeDirectory($resumeDir, 0755, true);
            }

            $resume->move($resumeDir, $resumeNewName);
            $data['resume'] = 'uploads/resume/' . $resumeNewName;
            $updatedParts[] = 'resume';
        }

        $hero->update($data);

        $message = empty($updatedParts)
            ? 'Hero Section updated successfully!'
            : 'Hero Section updated with ' . implode(' and ', $updatedParts) . ' successfully!';

        return redirect()->back()->with([
            'message' => $message,
            'alert-type' => 'success',
        ]);
    }
}
