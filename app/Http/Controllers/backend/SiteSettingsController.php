<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\SiteSettings;
use Illuminate\Http\Request;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class SiteSettingsController extends Controller
{
    public function SiteSettings(){
        $sData = SiteSettings::find(1);
        return view('backend.settings.site_settings', compact('sData'));

    } // End Method

    public function UpdateSiteSettings(Request $request){
        //156*156
        if($request->hasFile('logo')){
            $oldLogo = SiteSettings::find(1);
            //Delete old Logo
            if($oldLogo->logo){
                unlink($oldLogo->logo);
            }
        //Processing new logo
            $file = $request->file('logo');
            $imageName = 'Logo_'.hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
            $manager = new ImageManager(new Driver());
            $img = $manager->read($file);
            $img = $img->resize(156,156);
            $img = $img->tojpeg(80)->save(base_path('public/uploads/logo/'.$imageName));
            $logoPath = 'uploads/logo/'.$imageName;

            SiteSettings::find(1)->update([
                'phone' => $request->phone,
                'email' => $request->email,
                'address' => $request->address,
                'logo' => $logoPath,
                'footer_note' => $request->footer_note,

            ]);

            $notification = [
            'message' => 'Site Settings Updated with Logo Succussfully!',
            'alert-type' => 'info'
            ];

            return redirect()->back()->with($notification); 

        }

        SiteSettings::find(1)->update([
                'phone' => $request->phone,
                'email' => $request->email,
                'address' => $request->address,
                'footer_note' => $request->footer_note,

            ]);

            $notification = [
            'message' => 'Site Settings Updated without Logo Succussfully!',
            'alert-type' => 'info'
            ];

            return redirect()->back()->with($notification); 
        
    } //End Method
}
