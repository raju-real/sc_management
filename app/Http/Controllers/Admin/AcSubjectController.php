<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\AcClass;
use App\Model\AcDepartment;
use App\Model\AcSubject;
use App\Model\Helper;
use Illuminate\Http\Request;

class AcSubjectController extends Controller
{
    // List Data
    public function index(){
        $subject = AcSubject::query();
        $class = request()->get('class');
        $department = request()->get('department');
        $type = request()->get('type');
        $info_type = request()->get('info_type');
        $code = request()->get('code');
        $name = request()->get('name');

        if(isset($class)){
            $subject->where('class_id',$class);
        }
        if(isset($department)){
            $subject->where('department_id',$department);
        }
        if(isset($type)){
            $subject->where('type',$type);
        }
        if(isset($info_type)){
            $subject->where('info_type',$info_type);
        }
        if(isset($code)){
            $subject->where('code',$code);
        }
        if(isset($name)){
            $subject->where('name',"LIKE","%{$name}%");
        }

        $data = $subject->paginate(20);
        $classes = AcClass::active()->get();
        $departments = AcDepartment::active()->get();
        $religions = Helper::religions();
        return view('admin.academic.subject_list',compact('data','classes','departments','religions'));
    }

    // Create Form
    public function create(){
        $title = 'Add Subject';
        $route = route('admin.ac-subject.store');
        $classes = AcClass::active()->get();
        $departments = AcDepartment::active()->get();
        $religions = Helper::religions();
        return view('admin.academic.subject_add_edit',compact('title','route','classes','departments','religions'));
    }

    // Store Data
    public function store(Request $request){
       // return $request;
        $this->validate($request,
            [
                'class'=>'required',
                'religion'=>'required',
                'name'=>'required',
                'type'=>'required',
                'info_type'=>'required',
                'full_mark'=>'required|max:3',
                'theory_full_mark'=>'required|max:3',
                'theory_pass_mark'=>'required|max:3',
                'mcq_full_mark'=>'required|max:3',
                'mcq_pass_mark'=>'required|max:3',
                'practical_full_mark'=>'required|max:3',
                'practical_pass_mark'=>'required|max:3',
                'in_course_mark'=>'required|max:3',
                'min_in_course_mark'=>'required|max:3'
            ]);
        $row = new AcSubject();
        $row->class_id = $request->class;
        $row->department_id = $request->department;
        $row->religion_id = $request->religion;
        $row->code = $request->code;
        $row->name = $request->name;
        $row->type = $request->type;
        $row->info_type = $request->info_type;
        $row->full_mark = $request->full_mark;
        $row->theory_full_mark = $request->theory_full_mark;
        $row->theory_pass_mark = $request->theory_pass_mark;
        $row->mcq_full_mark = $request->mcq_full_mark;
        $row->mcq_pass_mark = $request->mcq_pass_mark;
        $row->practical_full_mark = $request->practical_full_mark;
        $row->practical_pass_mark = $request->practical_pass_mark;
        $row->in_course_mark = $request->in_course_mark;
        $row->min_in_course_mark = $request->min_in_course_mark;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.ac-subject.index')
                ->with(saveMessage());
        } else {
            return redirect()->route('admin.ac-subject.index')
                ->with(waringMessage());
        }
    }

    // Show Details
    public function show($id){
        $data = AcSubject::findOrFail($id);
        return view('admin.academic.subject_details',compact('data'));
    }

    // Edit Form
    public function edit($id){
        $data = AcSubject::findOrFail($id);
        $title = 'Edit Subject';
        $route = route('admin.ac-subject.update',$data->id);
        $classes = AcClass::active()->get();
        $departments = AcDepartment::active()->get();
        $religions = Helper::religions();
        return view('admin.academic.subject_add_edit',compact('data','title','route','classes','departments','religions'));
    }

    // Update Data
    public function update(Request $request,$id){
        $this->validate($request,
            [
                'class'=>'required',
                'religion'=>'required',
                'name'=>'required',
                'type'=>'required',
                'info_type'=>'required',
                'theory_full_mark'=>'required|max:3',
                'theory_pass_mark'=>'required|max:3',
                'mcq_full_mark'=>'required|max:3',
                'mcq_pass_mark'=>'required|max:3',
                'practical_full_mark'=>'required|max:3',
                'practical_pass_mark'=>'required|max:3',
                'in_course_mark'=>'required|max:3',
                'min_in_course_mark'=>'required|max:3'
            ]);
        $row = AcSubject::findOrFail($id);
        $row->class_id = $request->class;
        $row->department_id = $request->department;
        $row->religion_id = $request->religion;
        $row->code = $request->code;
        $row->name = $request->name;
        $row->type = $request->type;
        $row->info_type = $request->info_type;
        $row->full_mark = $request->full_mark;
        $row->theory_full_mark = $request->theory_full_mark;
        $row->theory_pass_mark = $request->theory_pass_mark;
        $row->mcq_full_mark = $request->mcq_full_mark;
        $row->mcq_pass_mark = $request->mcq_pass_mark;
        $row->practical_full_mark = $request->practical_full_mark;
        $row->practical_pass_mark = $request->practical_pass_mark;
        $row->in_course_mark = $request->in_course_mark;
        $row->min_in_course_mark = $request->min_in_course_mark;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.ac-subject.index')
                ->with(updateMessage());
        } else {
            return redirect()->route('admin.ac-subject.index')
                ->with(waringMessage());
        }
    }

    // Destroy Data
    public function destroy($id){
        $delete = AcSubject::findOrFail($id)->update(deletedRecord());
        if($delete){
            return redirect()->route('admin.ac-subject.index')
                ->with(errorMessage());
        } else {
            return redirect()->route('admin.ac-subject.index')
                ->with(waringMessage());
        }

    }
}
