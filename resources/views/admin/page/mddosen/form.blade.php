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
                        <label
                            class="form-label col-sm-2 required"
                            title="this field required"
                            data-bs-toggle="tooltip"
                            data-bs-trigger="hover"
                            data-bs-dismiss="click"
                            data-bs-placement="left"
                        >Kode Dosen</label>
                        <input
                            type="text" name="code" placeholder="You can only enter the letter only"
                            autofocus
                            class="form-control form-control-solid"
                            value="{{ old('code', (!empty($form->code)?$form->code:$code)) }}"
                        >
                        <div class="fv-plugins-message-container invalid-feedback">
                            @error("code")
                            <i class='fa fa-info-circle'></i> {{ $message }}
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-10">
                        <label
                            class="form-label col-sm-2 required"
                            title="this field required"
                            data-bs-toggle="tooltip"
                            data-bs-trigger="hover"
                            data-bs-dismiss="click"
                            data-bs-placement="left"
                        >Name</label>
                        <input
                            type="text" name="name" placeholder="You can only enter the letter only"
                            class="form-control form-control-solid"
                            value="{{ old('name', (!empty($form->name)?$form->name:null)) }}"
                        >
                        <div class="fv-plugins-message-container invalid-feedback">
                            @error("name")
                            <i class='fa fa-info-circle'></i> {{ $message }}
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-10">
                        <label
                            class="form-label col-sm-2 required"
                            title="this field required"
                            data-bs-toggle="tooltip"
                            data-bs-trigger="hover"
                            data-bs-dismiss="click"
                            data-bs-placement="left"
                        >Email</label>
                        <input
                            type="email" name="email"
                            class="form-control form-control-solid" placeholder="Please enter a valid email address"
                            value="{{ old('email', (!empty($form->email)?$form->email:null)) }}"
                        >
                        <div class="fv-plugins-message-container invalid-feedback">
                            @error("email")
                            <i class='fa fa-info-circle'></i> {{ $message }}
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-10">
                        <label
                            class="form-label col-sm-2 required"
                            title="this field required"
                            data-bs-toggle="tooltip"
                            data-bs-trigger="hover"
                            data-bs-dismiss="click"
                            data-bs-placement="left"
                        >Phone</label>
                        <input
                            type="number" name="phone"
                            class="form-control form-control-solid" placeholder="Please enter a valid email address"
                            value="{{ old('phone', (!empty($form->phone)?$form->phone:null)) }}"
                        >
                        <div class="fv-plugins-message-container invalid-feedback">
                            @error("phone")
                            <i class='fa fa-info-circle'></i> {{ $message }}
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-10">
                        <label
                            class="form-label col-sm-2"
                        >Password</label>
                        <input
                            type="password" name="password"
                            class="form-control form-control-solid"
                        >
                        <p class="text-muted">Please leave empty if not change</p>
                        <div class="fv-plugins-message-container invalid-feedback">
                            @error("password")
                            <i class='fa fa-info-circle'></i> {{ $message }}
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-10">
                        <label
                            class="form-label col-sm-2"
                        >Mata Kuliah</label>
                        <div class="d-flex justify-content-center align-items-center mb-8">
                            <select name="mata_kuliah" id="mata_kuliah" data-control="select2" class="form-select form-select-solid">
                                <option value="">Pilih Mata Kuliah**</option>
                                @foreach($matkul as $rowMatkul)
                                    <option
                                        value="{{ $rowMatkul->id }}"
                                        data-code="{{ $rowMatkul->code }}"
                                        data-name="{{ $rowMatkul->name }}"
                                    >{{ $rowMatkul->code }} - {{ $rowMatkul->name }}</option>
                                @endforeach
                            </select>
                            <a href="javascript:void(0)" class="add_matkul_button btn btn-danger">
                                <i class="fa fa-plus"></i>
                            </a>
                        </div>

                        <div class="row" id="contentMataKuliah">
                            @foreach(collect($form->courseTable) as $rowCourse)
                            <div class="d-flex align-items-center bg-white border-3 border-dashed rounded p-5 mb-7">
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="fw-bolder text-black fs-6">
                                        {{ $rowCourse->code }} {{ $rowCourse->name }}
                                    </a>
                                </div>
                                <a
                                    href="javascript:void(0)"
                                    data-value="{{ $rowCourse->name }}"
                                    data-code="{{ $rowCourse->code }}"
                                    class="remove_matkul_button btn btn-icon btn-icon-danger">
                                    <i class="fa fa-trash"></i>
                                </a>

                                <input type="hidden" name="matkul_id[]" value="{{ $rowCourse->id }}">
                            </div>
                            @endforeach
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
    <script>
        let matkul = [
            @foreach(collect($form->courseTable) as $rowCourse)
                "{{ $rowCourse->id }}",
            @endforeach
        ];
        $("#contentMataKuliah").on("click", ".remove_matkul_button", function (e) {
            e.preventDefault();
            const value = $(this).data('value')
            const i = matkul.findIndex(x => value === x)
            matkul.splice(i, 1)

            $(this).parent( 'div').remove()
        });

        $(document).on("click", ".add_matkul_button", function (e) { //user click on remove text
            e.preventDefault();
            const id = $("select[name='mata_kuliah']").val()
            const code = $("select[name='mata_kuliah']").find(":selected").data("code")
            const name = $("select[name='mata_kuliah']").find(":selected").data("name")

            if (id != null && id != undefined && id != '') {
                if (matkul.includes(id)) {
                    Swal.fire({
                        text: "Mata Kuliah already selected !",
                        icon: "info",
                        buttonsStyling: false,
                        confirmButtonText: "Ok",
                        customClass: {
                            confirmButton: "btn btn-primary"
                        }
                    })

                    return
                }
                matkul.push(id)

                let html = ""
                html += `
                        <div class="d-flex align-items-center bg-white border-3 border-dashed rounded p-5 mb-7">
                            <div class="flex-grow-1 me-2">
                                <a href="#" class="fw-bolder text-black fs-6">${code} ${name}</a>
                            </div>
                            <a
                                href="javascript:void(0)"
                                data-value="${name}"
                                data-code="${code}"
                                class="remove_matkul_button btn btn-icon btn-icon-danger"
                            >
                                <i class='fa fa-trash'></i>
                            </a>

                            <input type="hidden" name="matkul_id[]" value="${id}">
                        </div>`
                $("#contentMataKuliah").append(html)
            } else {
                Swal.fire({
                    text: "Submit Mata Kuliah first !",
                    icon: "info",
                    buttonsStyling: false,
                    confirmButtonText: "Ok",
                    customClass: {
                        confirmButton: "btn btn-primary"
                    }
                })
            }
        })
    </script>
@endpush
