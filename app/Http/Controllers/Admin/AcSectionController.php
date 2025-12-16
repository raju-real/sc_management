<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\AcSection;
use Illuminate\Http\Request;

class AcSectionController extends Controller
{
     // List Data
    public function index(){
        $data = AcSection::all();
        return view('admin.academic.section_list',compact('data'));
    }

    // Create Form
    public function create(){
        $title = 'Add Section';
        $route = route('admin.ac-section.store');
        return view('admin.academic.section_add_edit',compact('title','route'));
    }

    // Store Data
    public function store(Request $request){
        $this->validate($request,['name'=>'required']);
        $row = new AcSection();
        $row->name = $request->name;
        $row->description = $request->description;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.ac-section.index')
                ->with(saveMessage());
        } else {
            return redirect()->route('admin.ac-section.index')
                ->with(waringMessage());
        }
    }

    // Edit Form
    public function edit($id){
        $data = AcSection::findOrFail($id);
        $title = 'Edit Section';
        $route = route('admin.ac-section.update',$data->id);
        return view('admin.academic.section_add_edit',compact('data','title','route'));
    }

    // Update Data
    public function update(Request $request,$id){
        $this->validate($request,['name'=>'required']);
        $row = AcSection::findOrFail($id);
        $row->name = $request->name;
        $row->description = $request->description;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            //return updateMessage();
            return redirect()->route('admin.ac-section.index')
                ->with(updateMessage());
        } else {
            return redirect()->route('admin.ac-section.index')
                ->with(waringMessage());
        }
    }

    // Destroy Data
    public function destroy($id){
        $delete = AcSection::findOrFail($id)->update(deletedRecord());
        if($delete){
            return redirect()->route('admin.ac-section.index')
                ->with(errorMessage());
        } else {
            return redirect()->route('admin.ac-section.index')
                ->with(waringMessage());
        }

    }
}
