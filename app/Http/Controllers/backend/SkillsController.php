<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Skills;
use Illuminate\Http\Request;

class SkillsController extends Controller
{
    public function AddSkill(){
        return view('backend.skills.add_skill');

    }// End Method

    public function StoreSkill(Request $request){
        $file = $request->file('icon');
        $iconName = 'tech_'.hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/skills/'),$iconName);
        $iconPath = 'uploads/skills/'.$iconName;

        $skill = new Skills();
        $skill->icon = $iconPath;
        $skill->exp_level = $request->exp_level;
        $skill->technology_name = $request->technology;
        $skill->save();

          $notification = [
            'message' => 'Skill Added Succussfully!',
            'alert-type' => 'success'
            ];

            return redirect()->route('all.skills')->with($notification);

    }// End Method

    public function AllSkills(){
        $allSkills = Skills::all();
        return view('backend.skills.all_skills', compact('allSkills'));

    }// End Method

    Public function EditSkill($id){
        $skill = Skills::findOrFail($id);
        return view('backend.skills.edit_skill', compact('skill'));
    }// End Method

    public function UpdateSkill(Request $request){
        if($request->hasFile('icon')){
            $oldIcon = Skills::find($request->id)->icon;
            unlink($oldIcon);
            $file = $request->file('icon');
            $iconName = 'tech_'.hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/skills/'),$iconName);
            $iconPath = 'uploads/skills/'.$iconName;

            $skill = Skills::find($request->id);
            $skill->icon = $iconPath;
            $skill->exp_level = $request->exp_level;
            $skill->technology_name = $request->technology;
            $skill->save();

            $notification = [
            'message' => 'Skill Updated with Icon Succussfully!',
            'alert-type' => 'info'
            ];

            return redirect()->route('all.skills')->with($notification);
        }

        $skill = Skills::find($request->id);
            $skill->exp_level = $request->exp_level;
            $skill->technology_name = $request->technology;
            $skill->save();

            $notification = [
            'message' => 'Skill Updated without Icon Succussfully!',
            'alert-type' => 'info'
            ];

            return redirect()->route('all.skills')->with($notification);
          }// End Method

          public function DeleteSkill($id){
            $oldIcon = Skills::find($id)->icon;
            unlink($oldIcon);
            Skills::find($id)->delete();

             $notification = [
            'message' => 'Skill Deleted  Succussfully!',
            'alert-type' => 'success'
            ];

            return redirect()->back()->with($notification);

            
          }
}
