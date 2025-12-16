@extends('admin.layouts.app')
@section('title','Committee List')
@push('css')
@endpush

@section('content')
<div class="row">
    <div class="col-xl-12 mx-auto">
        <div class="row">
            <div class="col-xl-6 col-sm-6">
                <p class="pb-0 mb-0 h-title">Committee List</p>
            </div>
            <div class="col-xl-6 col-sm-6 align-right">
                <a href="{{ route('admin.committee.create') }}" class="badge badge-add">
                    <i class="fa fa-plus-circle"></i>
                    Add New
                </a>
            </div>
        </div>

        <hr/>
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
                                    <th scope="col">Name</th>
                                    <th scope="col">Start Date</th>
                                    <th scope="col">End Date</th>
                                    <th scope="col">Members</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($data))
                                    @foreach($data as $key=>$value)
                                        <tr>
                                            <th>{{ $key + 1 }}</th>
                                            <td>{{ $value->name ?? "N/A" }}</td>
                                            <td>{{ $value->start_date ? displayDate($value->start_date) : "N/A" }}</td>
                                            <td>{{ $value->end_date ? displayDate($value->end_date) : "N/A" }}</td>
                                            <td>
                                                {{ $value->members->count() }}
                                                <a href="{{ route('admin.committee-member.index',['committee'=>$value->id]) }}" class="badge badge-sm btn-warning">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                            </td>
                                            <td>{!! getStatus($value->status) !!}</td>
                                            <td>
                                                <a href="{{ route('admin.committee.edit',$value->id) }}" class="badge badge-sm btn-success">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a class="badge badge-sm btn-danger" type="button" onclick="deleteItem('delete-committee',{{ $value->id }})">
                                                    <i class="fa fa-trash"></i>
                                                </a>

                                                <form id="delete-committee-{{ $value->id }}" action="{{ route('admin.committee.destroy',$value->id) }}" method="POST" style="display: none;">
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
@endpush
