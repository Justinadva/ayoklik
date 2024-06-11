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
                        <div class="">
                            @if ($form->file)
                            <!-- Video.js Player -->
                                {{-- <video id="my-video" class="video-js" controls preload="auto" width="640" height="264" data-setup="{}">
                                    <source src="{{ asset($form->file) }}" type="video/mp4" />
                                    <p class="vjs-no-js">
                                        To view this video please enable JavaScript, and consider upgrading to a
                                        web browser that
                                        <a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>
                                    </p>
                                </video> --}}
                                <video width="600" controls>
                                    <source src="{{ asset($form->file) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                                {{-- <a href="{{ asset($form->file) }}" target="_blank" class="text-primary">See Video</a>                                 --}}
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
@push('head')
    <!-- Add Video.js CSS -->
    {{-- <link href="https://vjs.zencdn.net/7.14.3/video-js.css" rel="stylesheet" /> --}}
@endpush
@push('bottom')
    <!-- Add Video.js JavaScript -->
    {{-- <script src="https://vjs.zencdn.net/7.14.3/video.js"></script> --}}
@endpush

