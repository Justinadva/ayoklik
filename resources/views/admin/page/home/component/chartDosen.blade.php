<div class="card card-bordered mb-5">
    <div class="card-header">
        <h3 class="card-title">GRAFIK DOSEN PERBULAN</h3>
    </div>
    <div class="card-body">
        <div id="chartDosen" style="height: 350px;"></div>
    </div>
</div>

@push('bottom')
    <script type="application/javascript">
        const elementChartDosen = document.getElementById('chartDosen');
        const height = parseInt(KTUtil.css(elementChartDosen, 'height'));
        const labelColor = KTUtil.getCssVariableValue('--bs-gray-500');
        const borderColor = KTUtil.getCssVariableValue('--bs-gray-200');
        // const baseColor = KTUtil.getCssVariableValue('--bs-primary');
        const baseColor = "#C1A657";
        // const secondaryColor = KTUtil.getCssVariableValue('--bs-gray-300');
        const secondaryColor = "#AED9F9";

        const optionsDosen = {
            series: [{
                name: 'Dosen',
                data: [
                    @foreach($chartDosen as $rowChartDosen)
                        {!! $rowChartDosen->data !!},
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
                    @foreach($chartDosen as $rowChartDosen)
                        '{{ \Carbon\Carbon::create($rowChartDosen->new_date)->format('F Y') }}',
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
                        colors: labelColor,
                        fontSize: '12px'
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        colors: labelColor,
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
            colors: [baseColor, secondaryColor],
            grid: {
                borderColor: borderColor,
                strokeDashArray: 4,
                yaxis: {
                    lines: {
                        show: true
                    }
                }
            }
        };

        const chartWorshipper = new ApexCharts(elementChartDosen, optionsDosen);
        chartWorshipper.render();
    </script>
@endpush
