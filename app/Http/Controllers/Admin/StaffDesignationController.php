<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\StaffDesignation;
use Illuminate\Http\Request;

class StaffDesignationController extends Controller
{
    // List Data
    public function index(){
        $data = StaffDesignation::all();
        return view('admin.staff.designation',compact('data'));
    }

    // Create Form
    public function create(){
        $title = 'Add Designaiton';
        $route = route('admin.staff-designation.store');
        return view('admin.staff.add_edit_designation',compact('title','route'));
    }

    // Store Data
    public function store(Request $request){
        $this->validate($request,['name'=>'required']);
        $row = new StaffDesignation();
        $row->name = $request->name;
        $row->description = $request->description;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.staff-designation.index')
                ->with(saveMessage());
        } else {
            return redirect()->route('admin.staff-designation.index')
                ->with(waringMessage());
        }
    }

    // Edit Form
    public function edit($id){
        $data = StaffDesignation::findOrFail($id);
        $title = 'Edit Designaiton';
        $route = route('admin.staff-designation.update',$data->id);
        return view('admin.staff.add_edit_designation',compact('data','title','route'));
    }

    // Update Data
    public function update(Request $request,$id){
        $this->validate($request,['name'=>'required']);
        $row = StaffDesignation::findOrFail($id);
        $row->name = $request->name;
        $row->description = $request->description;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.staff-designation.index')
                ->with(updateMessage());
        } else {
            return redirect()->route('admin.staff-designation.index')
                ->with(waringMessage());
        }
    }

    // Destroy Data
    public function destroy($id){
        $delete = StaffDesignation::findOrFail($id)->update(deletedRecord());
        if($delete){
            return redirect()->route('admin.staff-designation.index')
                ->with(errorMessage());
        } else {
            return redirect()->route('admin.staff-designation.index')
                ->with(waringMessage());
        }

    }

}
