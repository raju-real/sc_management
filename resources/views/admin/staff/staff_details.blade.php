@extends('admin.layouts.app')
@section('title','Staff Member List')
@push('css')
@endpush

@section('content')
<div class="row">
    <div class="col-xl-12 mx-auto">
        <div class="row">
            <div class="col-xl-6 col-sm-6">
                <p class="pb-0 mb-0 h-title">Staff Member List</p>
            </div>
            <div class="col-xl-6 col-sm-6 align-right">
                <a href="{{ route('admin.staff-member.index') }}" class="btn btn-md btn-secondary">
                    Back
                </a>
            </div>
        </div>

        <hr/>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-bordered table-striped mb-0 text-nowrap" style="width: 100%">
                            <tbody>
                                <tr>
                                    <th>Status</th>
                                    <td class="text-center">:</td>
                                    <td>{!! getStatus($data->status) !!}</td>
                                </tr>
                               <tr>
                                   <th>Image</th>
                                   <td class="text-center">:</td>
                                   <td><img src="{{ asset($data->image) }}" alt="" class="img-100"></td>
                               </tr>
                                <tr>
                                   <th>Designation</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->designation->name ?? "N/A" }}</td>
                               </tr>
                               <tr>
                                   <th>Name (English)</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->english_name ?? "N/A" }}</td>
                               </tr>
                                <tr>
                                   <th>Name (Bangla)</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->bangla_name ?? "N/A" }}</td>
                                </tr>
                               <tr>
                                   <th>Mobile</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->mobile ?? "N/A" }}</td>
                               </tr>
                               <tr>
                                   <th>Email</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->email ?? "N/A" }}</td>
                               </tr>
                               <tr>
                                   <th>Join Date</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->join_date ? displayDate($data->join_date) : "N/A" }}</td>
                               </tr>
                               <tr>
                                   <th>Leaving Date</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->leaving_date ? displayDate($data->leaving_date) : "N/A" }}</td>
                               </tr>
                                <tr>
                                   <th>Gender</th>
                                   <td class="text-center">:</td>
                                   <td>{{ genderName($data->gender) }}</td>
                                </tr>
                                <tr>
                                   <th>Bio Data</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->bio_data ?? "N/A" }}</td>
                                 </tr>
                                <tr>
                                   <th>Address</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->address ?? "N/A" }}</td>
                                 </tr>
                                <tr>
                                    <th>Cv</th>
                                    <td class="text-center">:</td>
                                    <td>
                                        @if(isset($data->cv_path))
                                            <a href="{{ asset($data->cv_path) }}" target="_blank">
                                                view
                                            </a>
                                        @else
                                            {{ "Not Uploaded" }}
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')

@endpush
