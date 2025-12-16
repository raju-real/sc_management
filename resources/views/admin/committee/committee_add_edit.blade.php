@extends('admin.layouts.app')
@section('title',$title ?? "Add/Edit Data")
@push('css')
@endpush

@section('content')
<div class="row">
    <div class="col-xl-12 mx-auto">
        <div class="row">
            <div class="col-xl-12">
                <p class="pb-0 mb-0 h-title">{{ $title ?? "Add/Edit Data" }}</p>
            </div>
        </div>

        <hr/>
        <div class="card">
            <div class="card-body">
                <form action="{{ $route }}" method="POST">
                    @csrf
                    @isset($data)
                        @method('PUT')
                    @endisset
                    <div class="row">
                        <div class="col-md-4 mt-2">
                            <div class="form-group">
                                <label for="name">
                                    Committee Name
                                    <span>(<i class="fa fa-star text-danger font-size-12"></i>)</span>
                                </label>
                                <input type="text" name="name" value="{{ $data->name ?? old('name') ?? "" }}" class="form-control {{ borderError('name') }}">
                                {{ validationError('name') }}
                            </div>
                        </div>
                        <div class="col-md-4 mt-2">
                            <div class="form-group">
                                <label for="start_date">
                                    Start Date
                                    <span>(<i class="fa fa-star text-danger font-size-12"></i>)</span>
                                </label>
                                <input type="text" name="start_date" value="{{ $data->start_date ?? old('start_date') ?? "" }}" class="form-control date-picker {{ borderError('start_date') }}" autocomplete="off">
                                {{ validationError('start_date') }}
                            </div>
                        </div>
                        <div class="col-md-4 mt-2">
                            <div class="form-group">
                                <label for="end_date">
                                    End Date
                                </label>
                                <input type="text" name="end_date" value="{{ $data->end_date ?? old('end_date') ?? "" }}" class="form-control date-picker" autocomplete="off">
                            </div>
                        </div>

                        <div class="col-md-4 mt-2">
                            <label for="status">Status</label>
                            <div class="form-group">
                                {!! statusDropdown($data->status ?? "") !!}
                            </div>
                        </div>
                    </div>
                    <div class="form-button mt-3">
                        <button type="submit" class="btn btn-md btn-primary">
                            Submit
                        </button>
                        <a href="{{ route('admin.committee.index') }}" class="btn btn-md btn-secondary">
                            Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
@endpush
