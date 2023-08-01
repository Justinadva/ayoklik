@extends('admin.layout.index')
@section('content')

    <form method='get' id="form-limit-paging" action='{{Request::url()}}'>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group mb-5">
                    <div class="input-group input-group input-group-sm">
                            <span class="input-group-text">
                                <i class='fa fa-calendar'></i>
                            </span>
                        <input type="text" class="form-control input_datetime" name="range_date" id="range_date" value="{{ Request::get('range_date') }}" autocomplete="off"/>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @include('admin.page.home.component.chartDosen')

    @include('admin.page.home.component.chartRecord')

@endsection
@push('bottom')
    @if (App::getLocale() != 'en')
        <script src="{{ asset ('metro/assets/plugins/custom/daterangepicker/locales.min.js') }}"
                charset="UTF-8"></script>
    @endif

    <script type="text/javascript">
        const lang = '{{App::getLocale()}}';
        moment.locale(lang);
        $(function() {
            $('.input_datetime').daterangepicker({
                singleDatePicker: false,
                timePicker: false,
                timePickerIncrement: 1,
                timePicker24Hour: true,
                autoApply: false,
                showDropdowns: true,
                autoUpdateInput: false,
                locale: {
                    format: "YYYY/MM/DD",
                },
            }, function(start, end, label) {
                $('.input_datetime').val(start.format('YYYY/MM/DD') + ' - ' + end.format('YYYY/MM/DD'));
                $("#form-limit-paging").submit()
            });
        });
    </script>
@endpush
