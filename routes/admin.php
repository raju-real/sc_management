<?php

use Illuminate\Support\Facades\Route;

Route::view('/admin','admin_login')->name('admin');
Route::any('admin-login','LoginController@adminLogin')->name('admin.login');

Route::group(['as'=>'admin.','prefix'=>'admin','namespace'=>'Admin','middleware'=>['auth:admin','admin']],function (){
   Route::get('dashboard','DashboardController@dashboard')->name('dashboard');
   Route::resource('staff-designation','StaffDesignationController');
   Route::resource('staff-member','StaffMemberController');
   Route::resource('committee-designation','CommitteeDesignationController');
   Route::resource('committee','CommitteeController');
   Route::resource('committee-member','CommitteeMemberController');
   Route::resource('ac-class','AcClassController');
   Route::resource('ac-section','AcSectionController');
   Route::resource('ac-department','AcDepartmentController');
   Route::resource('ac-subject','AcSubjectController');
});
