<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Table\MdDosen\MdDosenRepositories;
use App\Repositories\Table\Record\RecordRepositories;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private
        $mdDosen,
        $record;
    public function __construct(
        MdDosenRepositories $mdDosen,
        RecordRepositories $record
    )
    {
        $this->mdDosen = $mdDosen;
        $this->record = $record;
    }
    /**
     * view dashboard
     */
    public function getIndex()
    {
        $range = request('range_date')?:date('Y-m-01').' - '.date('Y-m-t');

        $chartDosen = $this->mdDosen->model->newQuery()
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') new_date"),
                DB::raw('COUNT(id) as `data`'),
            )
            ->when($range, function ($q, $range) {
                $start = Carbon::parse(explode(' - ', $range)[0])->toDateString();
                $end = Carbon::parse(explode(' - ', $range)[1])->toDateString();
                return $q->whereDate('created_at', '<=', $end)
                    ->whereDate('created_at', '>=', $start);
            })
            ->groupBy('new_date')
            ->get();

        $chartRecord = $this->record->model->newQuery()
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') new_date"),
                DB::raw('COUNT(id) as `data`'),
            )
            ->when($range, function ($q, $range) {
                $start = Carbon::parse(explode(' - ', $range)[0])->toDateString();
                $end = Carbon::parse(explode(' - ', $range)[1])->toDateString();
                return $q->whereDate('created_at', '<=', $end)
                    ->whereDate('created_at', '>=', $start);
            })
            ->groupBy('new_date')
            ->get();

        return view('admin.page.home.home', compact(
            'chartDosen',
            'chartRecord'
        ));
    }
}
