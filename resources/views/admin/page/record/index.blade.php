@extends('admin.layout.table.index')
@section('table')

    <div class="table-responsive">
        <table id="table_dashboard" class="table table-hover table-rounded table-striped gs-4 gy-4 gx-4">
            <thead>
            <tr>
                <th>
                    <input type="checkbox" id="checkall">
                </th>
                <th>Created At</th>
                <th>Kelas</th>
                <th>Kode Dosen</th>
                <th>Dosen</th>
                <th>Kode Mata Kuliah</th>
                <th>Mata Kuliah</th>
                <th style="text-align:right">Action</th>
            </tr>
            </thead>
            <tbody>
            @if(count($result) <= 0)
                <tr>
                    <td colspan="8" class="text-center">Data not found.</td>
                </tr>
            @endif
            @foreach($result as $rowRes)
                <tr>
                    <td>
                        <input type="checkbox" class="checkbox" name="checkbox[]" value="{{ $rowRes->id }}">
                    </td>
                    <td>{{ \Carbon\Carbon::parse($rowRes->created_at)->format('Y-m-d H:i A') }}</td>
                    <td>{{ optional($rowRes->mdClass)->name }}</td>
                    <td>{{ optional($rowRes->dosen)->code }}</td>
                    <td>{{ optional($rowRes->dosen)->name }}</td>
                    <td>{{ optional($rowRes->course)->code }}</td>
                    <td>{{ optional($rowRes->course)->name }}</td>
                    <td>
                        @include('admin.layout.table.action', [
                            "buttonAction" => $buttonAction,
                            "isEdit" => $button->isEdit,
                            "isDelete" => $button->isDelete,
                            "isDetail" => $button->isDetail,
                            "id" => $rowRes->id
                        ])
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

@endsection
