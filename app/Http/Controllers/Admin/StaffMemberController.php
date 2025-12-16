<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\StaffDesignation;
use App\Model\StaffMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;
use Symfony\Component\Console\Input\Input;

class StaffMemberController extends Controller
{
    // List Data
    public function index(){
        $staff = StaffMember::query();
        $designation = request()->get('designation');
        $name = request()->get('name');
        $mobile = request()->get('mobile');
        $status = request()->get('status');
        if(isset($designation)){
            $staff->where('designation_id',$designation);
        }
        if(isset($name)){
            $staff->where('english_name',"LIKE","%{$name}%");
        }
        if(isset($mobile)){
            $staff->where('mobile',"LIKE","%{$mobile}%");
        }
        if(isset($status)){
            $staff->where('status',$status);
        }
        $data = $staff->get();
        $designations = StaffDesignation::all();
        return view('admin.staff.staff_list',compact('data','designations'));
    }

    // Create Form
    public function create(){
        $title = 'Add Staff';
        $route = route('admin.staff-member.store');
        $designations = StaffDesignation::all();
        return view('admin.staff.staff_add_edit',compact('title','route','designations'));
    }

    // Store Data
    public function store(Request $request){
        $this->validate($request,[
            'designation'=>'required',
            'staff_id'=>'required|unique:staff_members',
            'english_name'=>'required',
            'gender'=>'required',
            'mobile'=>'required|unique:staff_members',
            'email'=>'unique:staff_members',
            'edu_qualification'=>'required',
            'join_date'=>'required',
//            'image'=>'mimes:jpeg,jpg,png',
//            'cv_path'=>'mimes:pdf'
        ]);
        $row = new StaffMember();
        $row->designation_id = $request->designation;
        $row->staff_id = $request->staff_id;
        $row->english_name = $request->english_name;
        $row->bangla_name = $request->bangla_name;
        $row->gender = $request->gender;
        $row->mobile = $request->mobile;
        $row->email = $request->email;
        $row->edu_qualification = $request->edu_qualification;
        $row->bio_data = $request->bio_data;
        $row->address = $request->address;
        $row->subject = $request->subject;
        $row->join_date = dbDateFormat($request->join_date);
        $row->leaving_date = dbDateFormat($request->leaving_date);
        $row->password = Hash::make($request->password);
        if(isset($request->image) && $request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().$image->getClientOriginalName();
            $image_resize = Image::make($image->getRealPath());
            $image_resize->resize(165, 207);
            if (!file_exists('images/staff')) {
                mkdir('images/staff', 0777, true);
            }
            $image_resize->save('images/staff/' .$imageName);
            $row->image = 'images/staff/'.$imageName;
        }
        if(isset($request->cv_path) AND ($request->hasFile('cv_path'))){
            $fileName = uniqid() . $request->file('cv_path')->getClientOriginalName() . '.' . $request->file('cv_path')->getClientOriginalExtension();
            $request->file('cv_path')->move('images/staff/cv/', $fileName);
        }
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.staff-member.index')
                ->with(saveMessage());
        } else {
            return redirect()->route('admin.staff-member.index')
                ->with(waringMessage());
        }
    }

    // Show Data
    public function show($id){
        $data = StaffMember::findOrFail($id);
        return view('admin.staff.staff_details',compact('data'));
    }

    // Edit Form
    public function edit($id){
        $data = StaffMember::findOrFail($id);
        $title = 'Edit Staff Member';
        $route = route('admin.staff-member.update',$data->id);
        $designations = StaffDesignation::all();
        return view('admin.staff.staff_add_edit',compact('data','title','route','designations'));
    }

    // Update Data
    public function update(Request $request,$id){
        $this->validate($request,[
            'designation'=>'required',
            'staff_id'=>'required',
            'english_name'=>'required',
            'gender'=>'required',
            'mobile'=>'required',
            'edu_qualification'=>'required',
            'join_date'=>'required',
//            'image'=>'mimes:jpeg,jpg,png',
//            'cv_path'=>'mimes:pdf'
        ]);
        $row = StaffMember::findOrFail($id);
        $row->designation_id = $request->designation;
        $row->staff_id = $request->staff_id;
        $row->english_name = $request->english_name;
        $row->bangla_name = $request->bangla_name;
        $row->gender = $request->gender;
        $row->mobile = $request->mobile;
        $row->email = $request->email;
        $row->edu_qualification = $request->edu_qualification;
        $row->bio_data = $request->bio_data;
        $row->address = $request->address;
        $row->subject = $request->subject;
        $row->join_date = dbDateFormat($request->join_date);
        $row->leaving_date = dbDateFormat($request->leaving_date);
        $row->password = Hash::make($request->password);
        if($file = $request->file('image')) {
//            if(file_exists($category->image) AND !empty($category->image)){
//                unlink($category->image);
//            }
            $image = $request->file('image');
            $name = time().$image->getClientOriginalName();
            $image_resize = Image::make($image->getRealPath());
            $image_resize->resize(165,207);
            if (!file_exists('images/staff')) {
                mkdir('images/staff', 0777, true);
            }
            $image_resize->save('images/staff/' .$name);
            $imageName = 'images/staff/'.$name;

        } else{
            $imageName = $row->image;
        }
        $row->image = $imageName;

        if(isset($request->cv_path) AND ($request->hasFile('cv_path'))){
            $fileName = uniqid() . $request->file('cv_path')->getClientOriginalName() . '.' . $request->file('cv_path')->getClientOriginalExtension();
            $request->file('cv_path')->move('images/staff/cv/', $fileName);
        }
        $save = $row->save();

        if($save){
            return redirect()->route('admin.staff-member.index')
                ->with(updateMessage());
        } else {
            return redirect()->route('admin.staff-member.index')
                ->with(waringMessage());
        }
    }

    // Destroy Data
    public function destroy($id){
        $delete = StaffMember::findOrFail($id)->update(deletedRecord());
        if($delete){
            return redirect()->route('admin.staff-member.index')
                ->with(errorMessage());
        } else {
            return redirect()->route('admin.staff-member.index')
                ->with(waringMessage());
        }

    }
}
