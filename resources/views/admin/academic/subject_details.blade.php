@extends('admin.layouts.app')
@section('title','Subject Details')
@push('css')
@endpush

@section('content')
<div class="row">
    <div class="col-xl-12 mx-auto">
        <div class="row">
            <div class="col-xl-6 col-sm-6">
                <p class="pb-0 mb-0 h-title">Subject Details</p>
            </div>
            <div class="col-xl-6 col-sm-6 align-right">
                <a href="{{ route('admin.ac-subject.index') }}" class="btn btn-md btn-secondary">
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
                                   <th>Name</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->name ?? "N/A" }}</td>
                               </tr>
                               <tr>
                                   <th>Code</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->code ?? "N/A" }}</td>
                               </tr>
                                <tr>
                                   <th>Class</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->class->name ?? "N/A" }}</td>
                                </tr>
                               <tr>
                                   <th>Department</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->department->name ?? "N/A" }}</td>
                               </tr>
                               <tr>
                                   <th>Religion</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->religion_name ?? "N/A" }}</td>
                               </tr>
                               <tr>
                                   <th>Type</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->type_name ?? "N/A" }}</td>
                               </tr>
                                <tr>
                                   <th>Info Type</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->info_type_name ?? "N/A" }}</td>
                               </tr>
                                <tr>
                                   <th>Full Mark</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->full_mark ?? "0" }}</td>
                               </tr>
                                <tr>
                                   <th>Theory Full Mark</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->theory_full_mark ?? "0" }}</td>
                                </tr>
                                <tr>
                                   <th>Theory Pass Mark</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->theory_pass_mark ?? "0" }}</td>
                                </tr>
                                <tr>
                                   <th>Mcq Full Mark</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->mcq_full_mark ?? "0" }}</td>
                                </tr>
                                <tr>
                                   <th>Mcq Pass Mark</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->mcq_pass_mark ?? "0" }}</td>
                                </tr>
                                <tr>
                                   <th>Practical Full Mark</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->practical_full_mark ?? "0" }}</td>
                                </tr>
                                <tr>
                                   <th>Practical Pass Mark</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->practical_pass_mark ?? "0" }}</td>
                                </tr>
                                <tr>
                                   <th>In-course Mark</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->in_course_mark ?? "0" }}</td>
                                </tr>
                                <tr>
                                   <th>Minimum In-course Mark</th>
                                   <td class="text-center">:</td>
                                   <td>{{ $data->min_in_course_mark ?? "0" }}</td>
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
