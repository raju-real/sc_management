<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Committee;
use App\Model\CommitteeMember;
use App\Model\CommitteeDesignation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;

class CommitteeMemberController extends Controller
{
    // List Data
    public function index(){
        $member = CommitteeMember::query();
        $committee = request()->get('committee');
        $designation = request()->get('designation');
        $name = request()->get('name');
        $mobile = request()->get('mobile');
        $status = request()->get('status');
        if(isset($designation)){
            $member->where('designation_id',$designation);
        }
        if(isset($name)){
            $member->where('full_name',"LIKE","%{$name}%");
        }
        if(isset($mobile)){
            $member->where('mobile',"LIKE","%{$mobile}%");
        }
        if(isset($status)){
            $member->where('status',$status);
        }
        if (isset($committee)){
            $member->where('committee_id',$committee);
        }
        $data = $member->latest()->get();
        $designations = CommitteeDesignation::all();
        $committees = Committee::latest()->get();
        return view('admin.committee.member_list',compact('data','designations','committees'));

    }

    // Create Form
    public function create(){
        $title = 'Add Committee member';
        $route = route('admin.committee-member.store');
        $designations = CommitteeDesignation::active()->get();
        $committees = Committee::active()->get();
        return view('admin.committee.member_add_edit',compact('title','route','designations','committees'));
    }

    // Store Data
    public function store(Request $request){
        $this->validate($request,[
            'committee'=>'required',
            'designation'=>'required',
            'full_name'=>'required',
            'gender'=>'required',
            'mobile'=>'required',
            'status'=>'required'
        ]);
        $row = new CommitteeMember();
        $row->committee_id = $request->committee;
        $row->designation_id = $request->designation;
        $row->full_name = $request->full_name;
        $row->gender = $request->gender;
        $row->mobile = $request->mobile;
        $row->occupation = $request->occupation;
        $row->bio_data = $request->bio_data;
        $row->address = $request->address;
        if(isset($request->image) && $request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().$image->getClientOriginalName();
            $image_resize = Image::make($image->getRealPath());
            $image_resize->resize(165, 207);
            if (!file_exists('images/committee')) {
                mkdir('images/committee', 0777, true);
            }
            $image_resize->save('images/committee/' .$imageName);
            $row->image = 'images/committee/'.$imageName;
        }

        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.committee-member.index')
                ->with(saveMessage());
        } else {
            return redirect()->route('admin.committee-member.index')
                ->with(waringMessage());
        }
    }

    // Edit Form
    public function edit($id){
        $data = CommitteeMember::findOrFail($id);
        $title = 'Edit Committee member';
        $route = route('admin.committee-member.update',$data->id);
        $designations = CommitteeDesignation::active()->get();
        $committees = Committee::active()->get();
        return view('admin.committee.member_add_edit',compact('data','title','route','designations','committees'));
    }

    // Update Data
    public function update(Request $request,$id){
        $this->validate($request,[
            'committee'=>'required',
            'designation'=>'required',
            'full_name'=>'required',
            'gender'=>'required',
            'mobile'=>'required',
            'status'=>'required'
        ]);
        $row = CommitteeMember::findOrFail($id);
        $row->committee_id = $request->committee;
        $row->designation_id = $request->designation;
        $row->full_name = $request->full_name;
        $row->gender = $request->gender;
        $row->mobile = $request->mobile;
        $row->occupation = $request->occupation;
        $row->bio_data = $request->bio_data;
        $row->address = $request->address;
        if($file = $request->file('image')) {
            if(file_exists($row->image) AND !empty($row->image)){
                unlink($row->image);
            }
            $image = $request->file('image');
            $name = time().$image->getClientOriginalName();
            $image_resize = Image::make($image->getRealPath());
            $image_resize->resize(165,207);
            if (!file_exists('images/committee')) {
                mkdir('images/committee', 0777, true);
            }
            $image_resize->save('images/committee/' .$name);
            $imageName = 'images/committee/'.$name;

        } else{
            $imageName = $row->image;
        }
        $row->image = $imageName;

        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.committee-member.index')
                ->with(updateMessage());
        } else {
            return redirect()->route('admin.committee-member.index')
                ->with(waringMessage());
        }
    }

    // Destroy Data
    public function destroy($id){
        $delete = CommitteeMember::findOrFail($id)->update(deletedRecord());
        if($delete){
            return redirect()->route('admin.committee-member.index')
                ->with(errorMessage());
        } else {
            return redirect()->route('admin.committee-member.index')
                ->with(waringMessage());
        }

    }
}
