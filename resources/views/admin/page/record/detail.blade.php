@extends('admin.layout.index')
@section('page_title', $page_title)
@section('content')

    <a href='{{ $link }}' class='btn btn-default'>
        <i class='fa fa-chevron-circle-left'></i> Back
    </a>

    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title">{{ $page_title }}</h3>
        </div>
        <div class="card-body">

            <div class="row">
                <div class="col-md-2">
                    <div class="form-group mb-10">
                        <label class="form-check-label">Kelas</label>
                        <p class="text-dark fw-bolder">{{ optional($form->mdClass)->name }}</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-2">
                    <div class="form-group mb-10">
                        <label class="form-check-label">Kode Dosen</label>
                        <p class="text-dark fw-bolder">{{ optional($form->dosen)->code }}</p>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-10">
                        <label class="form-check-label">Dosen</label>
                        <p class="text-dark fw-bolder">{{ optional($form->dosen)->name }}</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-2">
                    <div class="form-group mb-10">
                        <label class="form-check-label">Kode Mata Kuliah</label>
                        <p class="text-dark fw-bolder">{{ optional($form->course)->code }}</p>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-10">
                        <label class="form-check-label">Mata Kuliah</label>
                        <p class="text-dark fw-bolder">{{ optional($form->course)->name }}</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-2">
                    <div class="form-group mb-10">
                        <label class="form-check-label">File</label>
                        <div>
                            @if ($form->file)
                                <a href="{{ asset($form->file) }}" target="_blank" class="text-primary">See Video</a>                                
                            @else
                                No Video Found                            
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
@push('bottom')
@endpush

