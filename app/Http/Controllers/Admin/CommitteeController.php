<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Committee;
use Illuminate\Http\Request;

class CommitteeController extends Controller
{
     // List Data
    public function index(){
        $data = Committee::latest()->get();
        return view('admin.committee.committee_list',compact('data'));
    }

    // Create Form
    public function create(){
        $title = 'Add Committee';
        $route = route('admin.committee.store');
        return view('admin.committee.committee_add_edit',compact('title','route'));
    }

    // Store Data
    public function store(Request $request){
        $this->validate($request,['name'=>'required','start_date'=>'required']);
        $row = new Committee();
        $row->name = $request->name;
        $row->start_date = date('Y-m-d',strtotime($request->start_date));
        $row->end_date = $request->end_date ? date('Y-m-d',strtotime($request->end_date)) : Null;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.committee.index')
                ->with(saveMessage());
        } else {
            return redirect()->route('admin.committee.index')
                ->with(waringMessage());
        }
    }

    // Edit Form
    public function edit($id){
        $data = Committee::findOrFail($id);
        $title = 'Edit Committee';
        $route = route('admin.committee.update',$data->id);
        return view('admin.committee.committee_add_edit',compact('data','title','route'));
    }

    // Update Data
    public function update(Request $request,$id){
        $this->validate($request,['name'=>'required']);
        $row = Committee::findOrFail($id);
        $row->name = $request->name;
        $row->start_date = date('Y-m-d',strtotime($request->start_date));
        $row->end_date = $request->end_date ? date('Y-m-d',strtotime($request->end_date)) : Null;
        $row->status = $request->status;
        $save = $row->save();

        if($save){
            return redirect()->route('admin.committee.index')
                ->with(updateMessage());
        } else {
            return redirect()->route('admin.committee.index')
                ->with(waringMessage());
        }
    }

    // Destroy Data
    public function destroy($id){
        $delete = Committee::findOrFail($id)->update(deletedRecord());
        if($delete){
            return redirect()->route('admin.committee.index')
                ->with(errorMessage());
        } else {
            return redirect()->route('admin.committee.index')
                ->with(waringMessage());
        }

    }
}
