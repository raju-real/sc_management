@extends('admin.layouts.app')
@section('title',$title ?? "Staff Designation")
@push('css')
@endpush

@section('content')
<div class="row">
    <div class="col-xl-12 mx-auto">
        <div class="row">
            <div class="col-xl-12">
                <p class="pb-0 mb-0 h-title">{{ $title ?? "Staff Designation" }}</p>
            </div>
        </div>

        <hr/>
        <div class="card">
            <div class="card-body">
                <form action="{{ $route }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @isset($data)
                        @method('PUT')
                    @endisset
                    <div class="row">
                        <div class="col-md-4 form-group mt-2">
                            <label for="name">
                                Designation Name {!! starSign() !!}
                            </label>
                            <select name="designation" id="designation" class="form-control single-select {{ borderError('designation') }}">
                                <option value="">Select Designation</option>
                                @foreach($designations as $designation)
                                    @if (isset($data))
                                        <option value="{{ $data->designation->id }}" selected>{{ $data->designation->name }}</option>
                                   @elseif (old('designation') == $designation->id)
                                        <option value="{{ $designation->id }}" selected>{{ $designation->name }}</option>
                                    @endif
                                    <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                                @endforeach
                            </select>
                            {{ validationError('designation') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="staff_id">
                                Staff ID {!! starSign() !!}
                            </label>
                            <input type="text" name="staff_id" value="{{ $data->staff_id ?? old('staff_id') ?? "" }}" id="staff_id" class="form-control {{ borderError('staff_id') }}">
                            {{ validationError('staff_id') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="en_name">
                                Name(English) {!! starSign() !!}
                            </label>
                            <input type="text" name="english_name" value="{{ $data->english_name ?? old('english_name') ?? "" }}" id="english_name" class="form-control {{ borderError('english_name') }}">
                            {{ validationError('english_name') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="bangla_name">Name(Bangla)</label>
                            <input type="text" name="bangla_name" value="{{ $data->bangla_name ?? old('bangla_name') ?? "" }}" id="bangla_name" class="form-control">
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="gender">
                                Gender {!! starSign() !!}
                            </label>
                            <select name="gender" id="gender" class="form-control {{ borderError('gender') }}">
                                @if(old('gender') !== null)
                                    <option value="{{ old('gender') }}">
                                        {{ genderName(old('gender')) }}
                                    </option>
                                @elseif(isset($data->gender))
                                    <option value="{{ $data->gender }}">
                                        {{ genderName($data->gender) }}
                                    </option>
                                @endif
                                <option value="1">Male</option>
                                <option value="2">Female</option>
                            </select>
                            {{ validationError('gender') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="mobile">Mobile {!! starSign() !!}</label>
                            <input type="text" name="mobile" value="{{ $data->mobile ?? old('mobile') ?? "" }}" id="mobile" class="form-control {{ borderError('mobile') }}">
                            {{ validationError('mobile') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="email">Email</label>
                            <input type="text" name="email" value="{{ $data->email ?? old('email') ?? "" }}" id="email" class="form-control {{ borderError('email') }}">
                            {{ validationError('email') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="edu_qualification">Educational Qualification {!! starSign() !!}</label>
                            <input type="text" name="edu_qualification" value="{{ $data->edu_qualification ?? old('edu_qualification') ?? "" }}" id="edu_qualification" class="form-control {{ borderError('edu_qualification') }}">
                            {{ validationError('edu_qualification') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="edu_qualification">Subject</label>
                            <input type="text" name="subject" value="{{ $data->subject ?? old('subject') ?? "" }}" id="subject" class="form-control {{ borderError('subject') }}">
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="join_date">
                                Join Date {!! starSign() !!}
                            </label>
                            <input type="text" name="join_date" value="{{ $data->join_date ?? old('join_date') ?? "" }}" id="join_date" class="form-control date-picker {{ borderError('join_date') }}" autocomplete="off">
                            {{ validationError('join_date') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="leaving_date">
                                Leaving Date
                            </label>
                            <input type="text" name="leaving_date" value="{{ $data->leaving_date ?? old('leaving_date') ?? "" }}" id="join_date" class="form-control date-picker" autocomplete="off">
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="image">Image</label>
                            <input type="file" name="image" id="image" class="form-control {{ borderError('image') }}">
                            {{ validationError('image') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="image">CV</label>
                            <input type="file" name="cv_path" id="cv_path" class="form-control {{ borderError('cv_path') }}">
                            {{ validationError('cv_path') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="bio_data">Bio Data</label>
                            <textarea name="bio_data" id="bio_data" class="form-control" cols="20" rows="1">{{ $data->bio_data ?? old('bio_data') ?? "" }}</textarea>
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="address">Address</label>
                            <textarea name="address" id="address" class="form-control" cols="30" rows="1">{{ $data->address ?? old('address') ?? "" }}</textarea>
                        </div>

                        <div class="col-md-4 form-group mt-2">
                            <label for="status">Status {!! starSign() !!}</label>
                            <div class="form-group">
                                {!! statusDropdown($data->status ?? "") !!}
                            </div>
                        </div>
                    </div>

                    <div class="form-button mt-3">
                        <button type="submit" class="btn btn-md btn-primary">
                            Submit
                        </button>
                        <a href="{{ route('admin.staff-member.index') }}" class="btn btn-md btn-secondary">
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
