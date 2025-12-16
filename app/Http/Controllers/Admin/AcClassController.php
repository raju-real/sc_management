<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\AcClass;
use Illuminate\Http\Request;

class AcClassController extends Controller
{
     // List Data
    public function index(){
        $data = AcClass::all();
        return view('admin.academic.class_list',compact('data'));
    }

    // Create Form
    public function create(){
        $title = 'Add Class';
        $route = route('admin.ac-class.store');
        return view('admin.academic.class_add_edit',compact('title','route'));
    }

    // Store Data
    public function store(Request $request){
        $this->validate($request,['name'=>'required']);
        $row = new AcClass();
        $row->name = $request->name;
        $row->description = $request->description;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.ac-class.index')
                ->with(saveMessage());
        } else {
            return redirect()->route('admin.ac-class.index')
                ->with(waringMessage());
        }
    }

    // Edit Form
    public function edit($id){
        $data = AcClass::findOrFail($id);
        $title = 'Edit Class';
        $route = route('admin.ac-class.update',$data->id);
        return view('admin.academic.class_add_edit',compact('data','title','route'));
    }

    // Update Data
    public function update(Request $request,$id){
        $this->validate($request,['name'=>'required']);
        $row = AcClass::findOrFail($id);
        $row->name = $request->name;
        $row->description = $request->description;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            //return updateMessage();
            return redirect()->route('admin.ac-class.index')
                ->with(updateMessage());
        } else {
            return redirect()->route('admin.ac-class.index')
                ->with(waringMessage());
        }
    }

    // Destroy Data
    public function destroy($id){
        $delete = AcClass::findOrFail($id)->update(deletedRecord());
        if($delete){
            return redirect()->route('admin.ac-class.index')
                ->with(errorMessage());
        } else {
            return redirect()->route('admin.ac-class.index')
                ->with(waringMessage());
        }

    }
}
