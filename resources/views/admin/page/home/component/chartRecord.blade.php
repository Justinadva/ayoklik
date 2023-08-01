<div class="card card-bordered mb-5">
    <div class="card-header">
        <h3 class="card-title">GRAFIK RECORD PERBULAN</h3>
    </div>
    <div class="card-body">
        <div id="chartRecord" style="height: 350px;"></div>
    </div>
</div>

@push('bottom')
    <script type="application/javascript">
        const elementChartRecord = document.getElementById('chartRecord');
        const height = parseInt(KTUtil.css(elementChartRecord, 'height'));
        const labelColor1 = KTUtil.getCssVariableValue('--bs-gray-500');
        const borderColor1 = KTUtil.getCssVariableValue('--bs-gray-200');
        // const baseColor = KTUtil.getCssVariableValue('--bs-primary');
        const baseColor1 = "#C1A657";
        // const secondaryColor = KTUtil.getCssVariableValue('--bs-gray-300');
        const secondaryColor1 = "#AED9F9";

        const optionsRecord = {
            series: [{
                name: 'Dosen',
                data: [
                    @foreach($chartRecord as $rowRecord)
                        {!! $rowRecord->data !!},
                    @endforeach
                ]
            }],
            chart: {
                fontFamily: 'inherit',
                type: 'bar',
                height: height,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: ['30%'],
                    endingShape: 'rounded'
                },
            },
            legend: {
                show: true,
                position: 'top',
                horizontalAlign: 'center'
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                // categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                categories: [
                    @foreach($chartRecord as $rowRecord)
                        '{{ \Carbon\Carbon::create($rowRecord->new_date)->format('F Y') }}',
                    @endforeach
                ],
                axisBorder: {
                    show: false,
                },
                axisTicks: {
                    show: false
                },
                labels: {
                    style: {
                        colors: labelColor1,
                        fontSize: '12px'
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        colors: labelColor1,
                        fontSize: '12px'
                    }
                }
            },
            fill: {
                opacity: 1
            },
            states: {
                normal: {
                    filter: {
                        type: 'none',
                        value: 0
                    }
                },
                hover: {
                    filter: {
                        type: 'none',
                        value: 0
                    }
                },
                active: {
                    allowMultipleDataPointsSelection: false,
                    filter: {
                        type: 'none',
                        value: 0
                    }
                }
            },
            tooltip: {
                style: {
                    fontSize: '12px'
                },
                y: {
                    formatter: function (val) {
                        return `${val} Orang`
                    }
                }
            },
            colors: [baseColor1, secondaryColor1],
            grid: {
                borderColor: borderColor1,
                strokeDashArray: 4,
                yaxis: {
                    lines: {
                        show: true
                    }
                }
            }
        };

        const chartRecord = new ApexCharts(elementChartRecord, optionsRecord);
        chartRecord.render();
    </script>
@endpush
