@extends('admin.layouts.app')
@section('title','Subject List')
@push('css')
@endpush

@section('content')
<div class="row">
    <div class="col-xl-12 mx-auto">
        <div class="row">
            <div class="col-xl-6 col-sm-6">
                <p class="pb-0 mb-0 h-title">Subject List</p>
            </div>
            <div class="col-xl-6 col-sm-6 align-right">
                <a href="{{ route('admin.ac-subject.create') }}" class="badge badge-add">
                    <i class="fa fa-plus-circle"></i>
                    Add New
                </a>
                <a href="{{ route('admin.ac-subject.index') }}" class="badge badge-reload">
                    <i class="fadeIn animated bx bx-refresh" aria-hidden="true"></i>
                </a>
            </div>
        </div>
        <hr/>

        <div class="accordion mb-2" id="searchPanle">
            <div class="accordion-item">
                <h2 class="accordion-header" id="customSearch">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    Custom Search
                  </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="customSearch" data-bs-parent="#searchPanle">
                    <div class="accordion-body p-2">
                        <form action="{{ route('admin.ac-subject.index') }}" method="GET">
                            <div class="row">
                                <div class="col-md-4 form-group mt-2">
                                    <label for="class">Class</label>
                                    <select name="class" id="class" class="form-control single-select">
                                        <option value="">Select Class</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 form-group mt-2">
                                    <label for="department">Department</label>
                                    <select name="department" id="department" class="form-control single-select">
                                        <option value="">Select Department</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 form-group mt-2">
                                    <label for="code">
                                        Subject Code
                                    </label>
                                    <input type="text" name="code" value="{{ $data->code ?? old('code') ?? "" }}" id="code" class="form-control">
                                </div>
                                <div class="col-md-4 form-group mt-2">
                                    <label for="name">
                                        Subject Name
                                    </label>
                                    <input type="text" name="name" id="name" class="form-control">
                                </div>
                                <div class="col-md-4 form-group mt-2">
                                    <label for="type">
                                        Subject Type
                                    </label>
                                    <select name="type" id="type" class="form-control single-select">
                                       <option value="" selected>Select Type</option>
                                        @for ($i=1;$i<=5;$i++)
                                        <option value="{{ $i }}">{{ subjectTypeName($i) }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-md-4 form-group mt-2">
                                    <label for="info_type">
                                        Subject Info Type
                                    </label>
                                    <select name="info_type" id="info_type" class="form-control single-select">
                                        <option value="" selected>Select Info Type</option>
                                        @for ($i=1;$i<=3;$i++)
                                        <option value="{{ $i }}">{{ subjectInfoTypeName($i) }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <input type="submit" value="Search" class="btn-search">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{ statusMessage() }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-bordered mb-0 text-nowrap">
                            <thead>
                                <tr>
                                    <th scope="col">Sl.no</th>
                                    <th scope="col">Class</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Code</th>
                                    <th scope="col">Subject Type</th>
                                    <th scope="col">Info Type</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($data))
                                    @foreach($data as $key=>$value)
                                        <tr>
                                            <th>{{ $key + 1 }}</th>
                                            <td>{{ $value->class->name ?? "N/A" }}</td>
                                            <td>{{ $value->name ?? "N/A" }}</td>
                                            <td>{{ $value->code ?? "N/A" }}</td>
                                            <td>{{ $value->type_name ?? "N/A" }}</td>
                                            <td>{{ $value->info_type_name ?? "N/A" }}</td>
                                            <td>{!! getStatus($value->status) !!}</td>
                                            <td>
                                                <a href="{{ route('admin.ac-subject.show',$value->id) }}" class="badge badge-sm btn-info">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.ac-subject.edit',$value->id) }}" class="badge badge-sm btn-success">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show">
                                        <div class="text-white">No Data Found !</div>
                                    </div>
                                @endif

                            </tbody>
                        </table>
                    </div>
                    <div class="pagination mt-2 align-right">
                        {{ $data->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
@endpush
