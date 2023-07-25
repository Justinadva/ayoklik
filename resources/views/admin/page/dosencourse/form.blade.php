@extends('admin.layout.index')
@section('page_title', $page_title)
@section('content')

    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title">{{ $page_title }}</h3>
        </div>
        <form action="{{ $link }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('POST') }}
            <div class="card-body">
                <div class="col-md-10">

                    <div class="form-group mb-10">
                        <label class="form-label col-sm-3 required" title="this field required"
                               data-bs-toggle="tooltip" data-bs-trigger="hover"
                               data-bs-dismiss="click" data-bs-placement="left">Mata Kuliah</label>
                        <select name="dosen" id="dosen" data-control="select2" class="form-select form-select-solid">
                            <option value="">Pilih Mata Kuliah**</option>
                            @foreach($dosen as $rowDosen)
                                <option
                                    value="{{ $rowDosen->id }}"
                                    @if($rowDosen->id == old('course', (!empty($form->md_dosen_id)?$form->md_dosen_id:null))) selected @endif
                                >{{ $rowDosen->name }}</option>
                            @endforeach
                        </select>
                        <div class="fv-plugins-message-container invalid-feedback">
                            @error("dosen")
                            <i class='fa fa-info-circle'></i> {{ $message }}
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-10">
                        <label class="form-label col-sm-3 required" title="this field required"
                               data-bs-toggle="tooltip" data-bs-trigger="hover"
                               data-bs-dismiss="click" data-bs-placement="left">Mata Kuliah</label>
                        <select name="course" id="course" data-control="select2" class="form-select form-select-solid">
                            <option value="">Pilih Mata Kuliah**</option>
                            @foreach($course as $rowCourse)
                                <option
                                    value="{{ $rowCourse->id }}"
                                    @if($rowCourse->id == old('course', (!empty($form->md_course_id)?$form->md_course_id:null))) selected @endif
                                >{{ $rowCourse->name }}</option>
                            @endforeach
                        </select>
                        <div class="fv-plugins-message-container invalid-feedback">
                            @error("course")
                            <i class='fa fa-info-circle'></i> {{ $message }}
                            @enderror
                        </div>
                    </div>

                </div>
            </div>

            <div class="card-footer border-0">
                <a
                    href='{{ adminMainRoute("") }}'
                    class='btn btn-default'
                ><i class='fa fa-chevron-circle-left'></i> Back</a>
                <button type="submit" class="btn btn-success">Save</button>
            </div>
        </form>
    </div>

@endsection
@push('bottom')
@endpush
