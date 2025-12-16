<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

// Common status dropdown helper
if (! function_exists('statusDropdown')) {
    function statusDropdown($status="")
    {
        return view('partial.helpers.status_dropdown',compact('status'));
    }
}

// Status display for all table row
if (! function_exists('getStatus')) {
    function getStatus($status)
    {
        if($status == 1){
            return '<span class="badge bg-primary">Active</span>';
        } elseif ($status == 2){
            return '<span class="badge bg-danger">In Active</span>';
        }
    }
}

// Data store notification message
if (! function_exists('saveMessage')) {
    function saveMessage()
    {
        return [
            'status'=>'success',
            'type'=>'store',
            'message'=>'Data Saved Successfully'
        ];
    }
}

// Data update notification message
if (! function_exists('updateMessage')) {
    function updateMessage()
    {
        return [
            'status'=>'success',
            'type'=>'update',
            'message'=>'Data Updated Successfully'
        ];
    }
}

// Warning notification message
if (! function_exists('waringMessage')) {
    function waringMessage()
    {
        return [
            'status'=>'error',
            'type'=>'warning',
            'message'=>'Data Not Saved, Something Wrong !'
        ];
    }
}

// Error notification message
if (! function_exists('errorMessage')) {
    function errorMessage()
    {
        return [
            'status'=>'error',
            'type'=>'danger',
            'message'=>'Data Deleted Successfully'
        ];
    }
}

// Star sign for input label in form
if(!function_exists('starSign')){
    function starSign()
    {
        return "<span>"."(<i class="."'"."fa fa-star text-danger font-size-12"."'"."></i>)" ."</span>";
    }
}

// Status message display
if(!function_exists('statusMessage')){
    function statusMessage()
    {
        return view('partial.helpers.status_message');
    }
}

// Delete operation handle
if(!function_exists('deletedRecord')){
    function deletedRecord()
    {
        return [
            'record_status'=>2,
            'deleted_by'=> Auth::check() ? Auth::user()->id : Null,
            'deleted_at'=> Carbon::now()
        ];
    }
}

// Display validation error message
if(!function_exists('validationError')){
    function validationError($field)
    {
        return view('partial.helpers.validation_error',compact('field'));
    }
}

// Border error during form validation
if(!function_exists('borderError')){
    function borderError($field)
    {
        return view('partial.helpers.border_error',compact('field'));
    }
}

// Return gender name 
if(!function_exists('genderName')){
    function genderName($field)
    {
        if($field == 1){
            return 'Male';
        } elseif ($field == 2){
            return 'Female';
        }
    }
}

// Table image view formatter
if(!function_exists('displayImage')){
    function displayImage($image)
    {
        return view('partial.helpers.table_image',compact('image'));
    }
}

// Return date format on data insert
if(!function_exists('dbDateFormat')){
    function dbDateFormat($date)
    {
        return date('Y-m-d',strtotime($date));
    }
}

// Return date format to display
if(!function_exists('displayDate')){
    function displayDate($date)
    {
        return date('d-m-Y',strtotime($date));
    }
}

// Academic subject type name
if(!function_exists('subjectTypeName')){
    function subjectTypeName($type)
    {
        $typeName = "";
        if($type == 1){
            $typeName = "Theory";
        }elseif($type == 2){
            $typeName = "Practical";
        }elseif($type == 3){
            $typeName = "Ict";
        }elseif($type == 4){
            $typeName = "Viva";
        }elseif($type == 5){
            $typeName = "Term Paper";
        }
        return $typeName;
    }
}

// Academic subject infor type name
if(!function_exists('subjectInfoTypeName')){
    function subjectInfoTypeName($info_type)
    {
        $infoTypeName = "";
        if($info_type == 1){
            $infoTypeName = "Compulsory";
        }elseif($info_type == 2){
            $infoTypeName = "Optional";
        }elseif($info_type == 3){
            $infoTypeName = "Elective";
        }

        return $infoTypeName;
    }
}

