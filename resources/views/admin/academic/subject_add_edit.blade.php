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
                        <div class="col-md-4 form-group mt-2">
                            <label for="class">
                                Class Name {!! starSign() !!}
                            </label>
                            <select name="class" id="class" class="form-control single-select {{ borderError('class') }}">
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    @if (isset($data))
                                        <option value="{{ $data->class->id ?? '' }}" selected>{{ $data->class->name ?? '' }}</option>
                                   @elseif (old('class') == $class->id)
                                        <option value="{{ $class->id }}" selected>{{ $class->name }}</option>
                                    @endif
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                            {{ validationError('class') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="department">
                                Department
                            </label>
                            <select name="department" id="department" class="form-control single-select">
                                <option value="">N/A</option>
                                @foreach($departments as $department)
                                    @if (isset($data))
                                        @if($data->department_id != null)
                                            <option value="{{ $data->department->id ?? '' }}" selected>{{ $data->department->name ?? '' }}</option>
                                        @else
                                            <option value="">N/A</option>
                                        @endif
                                   @elseif (old('department') == $department->id)
                                        <option value="{{ $department->id }}" selected>{{ $department->name }}</option>
                                    @endif
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="religion">
                                Religion
                            </label>
                            <select name="religion" id="religion" class="form-control single-select">
                                <option value="0">All</option>
                                @foreach($religions as $religion)
                                    @if (isset($data))
                                        <option value="{{ $data->religion_id ?? '' }}" selected>{{ $data->religion_name ?? '' }}</option>
                                   @elseif (old('religion') == $religion['id'])
                                        <option value="{{ $religion['id'] }}" selected>{{ $religion['name'] }}</option>
                                    @endif
                                    <option value="{{ $religion['id'] }}">{{ $religion['name'] }}</option>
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
                                Subject Name {!! starSign() !!}
                            </label>
                            <input type="text" name="name" value="{{ $data->name ?? old('name') ?? "" }}" id="name" class="form-control {{ borderError('name') }}">
                            {{ validationError('name') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="type">
                                Subject Type {!! starSign() !!}
                            </label>
                            <select name="type" id="type" class="form-control single-select {{ borderError('type') }}">
                                @if(isset($data))
                                    <option value="{{ $data->type }}" selected>{{ $data->type_name }}</option>
                                @elseif(!empty(old('type')))
                                    <option value="{{ old('type') }}">{{ subjectTypeName(old('type')) }}</option>
                                @else
                                    <option value="" selected>Select Type</option>
                                @endif
                                @for ($i=1;$i<=5;$i++)
                                <option value="{{ $i }}">{{ subjectTypeName($i) }}</option>
                                @endfor
                            </select>
                            {{ validationError('type') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="info_type">
                                Subject Info Type {!! starSign() !!}
                            </label>
                            <select name="info_type" id="info_type" class="form-control single-select {{ borderError('info_type') }}">
                                @if(isset($data))
                                    <option value="{{ $data->info_type }}" selected>{{ $data->info_type_name }}</option>
                                @elseif(!empty(old('info_type')))
                                    <option value="{{ old('info_type') }}">{{ subjectTypeName(old('info_type')) }}</option>
                                @else
                                    <option value="" selected>Select Info Type</option>
                                @endif
                                @for ($i=1;$i<=3;$i++)
                                <option value="{{ $i }}">{{ subjectInfoTypeName($i) }}</option>
                                @endfor

                            </select>
                            {{ validationError('info_type') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="full_mark">
                                Full Mark {!! starSign() !!}
                            </label>
                            <input type="text" name="full_mark" value="{{ $data->full_mark ?? old('full_mark') ?? "0" }}" id="full_mark" class="form-control {{ borderError('full_mark') }}">
                            {{ validationError('full_mark') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="theory_full_mark">
                                Theory Full Mark {!! starSign() !!}
                            </label>
                            <input type="text" name="theory_full_mark" value="{{ $data->theory_full_mark ?? old('theory_full_mark') ?? "0" }}" id="theory_full_mark" class="form-control {{ borderError('theory_full_mark') }}">
                            {{ validationError('theory_full_mark') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="theory_pass_mark">
                                Theory Pass Mark {!! starSign() !!}
                            </label>
                            <input type="text" name="theory_pass_mark" value="{{ $data->theory_pass_mark ?? old('theory_pass_mark') ?? "0" }}" id="theory_pass_mark" class="form-control {{ borderError('theory_pass_mark') }}">
                            {{ validationError('theory_pass_mark') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="mcq_full_mark">
                                Mcq Full Mark {!! starSign() !!}
                            </label>
                            <input type="text" name="mcq_full_mark" value="{{ $data->mcq_full_mark ?? old('mcq_full_mark') ?? "0" }}" id="mcq_full_mark" class="form-control {{ borderError('mcq_full_mark') }}">
                            {{ validationError('mcq_full_mark') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="mcq_pass_mark">
                                Mcq Pass Mark {!! starSign() !!}
                            </label>
                            <input type="text" name="mcq_pass_mark" value="{{ $data->mcq_pass_mark ?? old('mcq_pass_mark') ?? "0" }}" id="mcq_pass_mark" class="form-control {{ borderError('mcq_pass_mark') }}">
                            {{ validationError('mcq_pass_mark') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="practical_full_mark">
                                Practical Full Mark {!! starSign() !!}
                            </label>
                            <input type="text" name="practical_full_mark" value="{{ $data->practical_full_mark ?? old('practical_full_mark') ?? "0" }}" id="practical_full_mark" class="form-control {{ borderError('practical_full_mark') }}">
                            {{ validationError('practical_full_mark') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="practical_pass_mark">
                                Practical Pass Mark {!! starSign() !!}
                            </label>
                            <input type="text" name="practical_pass_mark" value="{{ $data->practical_pass_mark ?? old('practical_pass_mark') ?? "0" }}" id="practical_pass_mark" class="form-control {{ borderError('practical_pass_mark') }}">
                            {{ validationError('practical_pass_mark') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="in_course_mark">
                                In Course Mark {!! starSign() !!}
                            </label>
                            <input type="text" name="in_course_mark" value="{{ $data->in_course_mark ?? old('in_course_mark') ?? "0" }}" id="in_course_mark" class="form-control {{ borderError('in_course_mark') }}">
                            {{ validationError('in_course_mark') }}
                        </div>
                        <div class="col-md-4 form-group mt-2">
                            <label for="min_in_course_mark">
                                Minimum In Course Mark {!! starSign() !!}
                            </label>
                            <input type="text" name="min_in_course_mark" value="{{ $data->min_in_course_mark ?? old('min_in_course_mark') ?? "0" }}" id="min_in_course_mark" class="form-control {{ borderError('min_in_course_mark') }}">
                            {{ validationError('min_in_course_mark') }}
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
                        <a href="{{ route('admin.ac-subject.index') }}" class="btn btn-md btn-secondary">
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
