<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\AcDepartment;
use Illuminate\Http\Request;

class AcDepartmentController extends Controller
{
    // List Data
    public function index(){
        $data = AcDepartment::all();
        return view('admin.academic.department_list',compact('data'));
    }

    // Create Form
    public function create(){
        $title = 'Add Department';
        $route = route('admin.ac-department.store');
        return view('admin.academic.department_add_edit',compact('title','route'));
    }

    // Store Data
    public function store(Request $request){
        $this->validate($request,['name'=>'required']);
        $row = new AcDepartment();
        $row->name = $request->name;
        $row->description = $request->description;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.ac-department.index')
                ->with(saveMessage());
        } else {
            return redirect()->route('admin.ac-department.index')
                ->with(waringMessage());
        }
    }

    // Edit Form
    public function edit($id){
        $data = AcDepartment::findOrFail($id);
        $title = 'Edit Department';
        $route = route('admin.ac-department.update',$data->id);
        return view('admin.academic.department_add_edit',compact('data','title','route'));
    }

    // Update Data
    public function update(Request $request,$id){
        $this->validate($request,['name'=>'required']);
        $row = AcDepartment::findOrFail($id);
        $row->name = $request->name;
        $row->description = $request->description;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            //return updateMessage();
            return redirect()->route('admin.ac-department.index')
                ->with(updateMessage());
        } else {
            return redirect()->route('admin.ac-department.index')
                ->with(waringMessage());
        }
    }

    // Destroy Data
    public function destroy($id){
        $delete = AcDepartment::findOrFail($id)->update(deletedRecord());
        if($delete){
            return redirect()->route('admin.ac-department.index')
                ->with(errorMessage());
        } else {
            return redirect()->route('admin.ac-department.index')
                ->with(waringMessage());
        }

    }
}
