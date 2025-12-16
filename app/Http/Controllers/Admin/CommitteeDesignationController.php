<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\CommitteeDesignation;
use Illuminate\Http\Request;

class CommitteeDesignationController extends Controller
{
    // List Data
    public function index(){
        $data = CommitteeDesignation::all();
        return view('admin.committee.designation',compact('data'));
    }

    // Create Form
    public function create(){
        $title = 'Add Designaiton';
        $route = route('admin.committee-designation.store');
        return view('admin.committee.add_edit_designation',compact('title','route'));
    }

    // Store Data
    public function store(Request $request){
        $this->validate($request,['name'=>'required']);
        $row = new CommitteeDesignation();
        $row->name = $request->name;
        $row->description = $request->description;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.committee-designation.index')
                ->with(saveMessage());
        } else {
            return redirect()->route('admin.committee-designation.index')
                ->with(waringMessage());
        }
    }

    // Edit Form
    public function edit($id){
        $data = CommitteeDesignation::findOrFail($id);
        $title = 'Edit Designaiton';
        $route = route('admin.committee-designation.update',$data->id);
        return view('admin.committee.add_edit_designation',compact('data','title','route'));
    }

    // Update Data
    public function update(Request $request,$id){
        $this->validate($request,['name'=>'required']);
        $row = CommitteeDesignation::findOrFail($id);
        $row->name = $request->name;
        $row->description = $request->description;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            //return updateMessage();
            return redirect()->route('admin.committee-designation.index')
                ->with(updateMessage());
        } else {
            return redirect()->route('admin.committee-designation.index')
                ->with(waringMessage());
        }
    }

    // Destroy Data
    public function destroy($id){
        $delete = CommitteeDesignation::findOrFail($id)->update(deletedRecord());
        if($delete){
            return redirect()->route('admin.committee-designation.index')
                ->with(errorMessage());
        } else {
            return redirect()->route('admin.committee-designation.index')
                ->with(waringMessage());
        }

    }
}
