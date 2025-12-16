@extends('admin.layouts.app')
@section('title',$title ?? "Committee Designation")
@push('css')
@endpush

@section('content')
<div class="row">
    <div class="col-xl-12 mx-auto">
        <div class="row">
            <div class="col-xl-12">
                <p class="pb-0 mb-0 h-title">{{ $title ?? "Committee Designation" }}</p>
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">
                                    Designation Name
                                    <span>(<i class="fa fa-star text-danger font-size-12"></i>)</span>
                                </label>
                                <input type="text" name="name" value="{{ $data->name ?? old('name') ?? "" }}" class="form-control {{ borderError('name') }}">
                                {{ validationError('name') }}
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="" cols="10" rows="1" class="form-control">{{ $data->description ?? "" }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="status">Status</label>
                            <div class="form-group">
                                {!! statusDropdown($data->status ?? "") !!}
                            </div>
                        </div>
                    </div>
                    <div class="form-button mt-3">
                        <button type="submit" class="btn btn-md btn-primary">
                            Save
                        </button>
                        <a href="{{ route('admin.committee-designation.index') }}" class="btn btn-md btn-secondary">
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
