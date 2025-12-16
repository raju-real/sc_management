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
                                Committee Name {!! starSign() !!}
                            </label>
                            <select name="committee" id="committee" class="form-control single-select {{ borderError('committee') }}">
                                <option value="">Select Committee</option>
                                @foreach($committees as $committee)
                                    @if (isset($data))
                                        <option value="{{ $data->committee->id ?? '' }}" selected>{{ $data->committee->name ?? '' }}</option>
                                   @elseif (old('committee') == $committee->id)
                                        <option value="{{ old('committee') }}" selected>{{ $committee->name }}</option>
                                    @endif
                                    <option value="{{ $committee->id }}">{{ $committee->name }}</option>
                                @endforeach
                            </select>
                            {{ validationError('committee') }}
                        </div>

                        <div class="col-md-4 form-group mt-2">
                            <label for="name">
                                Designation Name {!! starSign() !!}
                            </label>
                            <select name="designation" id="designation" class="form-control single-select {{ borderError('designation') }}">
                                <option value="">Select Designation</option>
                                @foreach($designations as $designation)
                                    @if (isset($data))
                                        <option value="{{ $data->designation->id ?? '' }}" selected>{{ $data->designation->name ?? '' }}</option>
                                   @elseif (old('designation') == $designation->id)
                                        <option value="{{ old('designation') }}" selected>{{ $designation->name }}</option>
                                    @endif
                                    <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                                @endforeach
                            </select>
                            {{ validationError('designation') }}
                        </div>

                        <div class="col-md-4 form-group mt-2">
                            <label for="full_name">
                                Full Name {!! starSign() !!}
                            </label>
                            <input type="text" name="full_name" value="{{ $data->full_name ?? old('full_name') ?? "" }}" id="full_name" class="form-control {{ borderError('full_name') }}">
                            {{ validationError('full_name') }}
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
                            <label for="occupation">Occupation</label>
                            <input type="text" name="occupation" value="{{ $data->occupation ?? old('occupation') ?? "" }}" id="occupation" class="form-control">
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
                            <label for="image">Image</label>
                            <input type="file" name="image" id="image" class="form-control {{ borderError('image') }}">
                            {{ validationError('image') }}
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
                        <a href="{{ route('admin.committee-member.index') }}" class="btn btn-md btn-secondary">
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
