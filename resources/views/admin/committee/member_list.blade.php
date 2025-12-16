@extends('admin.layouts.app')
@section('title','Committee Member List')
@push('css')
@endpush

@section('content')
<div class="row">
    <div class="col-xl-12 mx-auto">
        <div class="row">
            <div class="col-xl-6 col-sm-6">
                <p class="pb-0 mb-0 h-title">Committee Member List</p>
            </div>
            <div class="col-xl-6 col-sm-6 align-right">
                <a href="{{ route('admin.committee-member.create') }}" class="badge badge-add">
                    <i class="fa fa-plus-circle"></i>
                    Add New
                </a>
                 <a href="{{ route('admin.committee-member.index') }}" class="badge badge-reload">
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
                        <form action="{{ route('admin.committee-member.index') }}" method="GET">
                            <div class="row">
                                <div class="col-md-4 form-group mt-2">
                                    <label for="department">Committee</label>
                                    <select name="committee" id="committee" class="form-control single-select">
                                        <option value="">Select Committee</option>
                                        @foreach($committees as $committee)
                                            <option value="{{ $committee->id }}">{{ $committee->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 form-group mt-2">
                                    <label for="department">Designation</label>
                                    <select name="designation" id="designation" class="form-control single-select">
                                        <option value="">Select Designation</option>
                                        @foreach($designations as $designation)
                                            <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 form-group mt-2">
                                    <label for="mobile">
                                        Mobile
                                    </label>
                                    <input type="text" name="mobile" value="" id="mobile" class="form-control">
                                </div>
                                <div class="col-md-4 form-group mt-2">
                                    <label for="name">
                                        Name
                                    </label>
                                    <input type="text" name="name" id="name" class="form-control">
                                </div>
                                <div class="col-md-4 mt-2">
                                    <label for="status">Status</label>
                                    <div class="form-group">
                                        {!! statusDropdown() !!}
                                    </div>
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
                        <table class="table table-bordered table-striped mb-0 text-nowrap" id="committee-member-table" style="width: 100%">
                            <thead>
                                <tr>
                                    <th scope="col">Sl.no</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Designation</th>
                                    <th scope="col">Gender</th>
                                    <th scope="col">Mobile</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($data))
                                    @foreach($data as $key=>$value)
                                        <tr>
                                            <th>{{ $key + 1 }}</th>
                                            <td>{!! displayImage($value->image) !!}</td>
                                            <td>{{ $value->full_name ?? "N/A" }}</td>
                                            <td>{{ $value->designation->name ?? "N/A" }}</td>
                                            <td>{!! genderName($value->gender) !!}</td>
                                            <td>{{ $value->mobile ?? "N/A" }}</td>
                                            <td>{!! getStatus($value->status) !!}</td>
                                            <td>
                                                <a href="{{ route('admin.committee-member.show',$value->id) }}" class="badge badge-sm btn-info">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.committee-member.edit',$value->id) }}" class="badge badge-sm btn-success">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a class="badge badge-sm btn-danger" type="button" onclick="deleteItem('delete-committee-member',{{ $value->id }})">
                                                    <i class="fa fa-trash"></i>
                                                </a>

                                                <form id="delete-committee-member-{{ $value->id }}" action="{{ route('admin.committee-member.destroy',$value->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
    <script>
        $('#committee-member-table').DataTable({
            searching: false,
            paging: false,
            info: true
        });
    </script>
@endpush
