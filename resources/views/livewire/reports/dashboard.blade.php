
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        {{-- <x-search-form :placeholder="__('sales.customer_vat_number')" wire:model.debounce.500ms="search" /> --}}
        <x-select query="fiscal_years" id="filter_fiscal_year0" name="filter_fiscal_year0" placeholder="{{ __('generic.choose') }}" skin="inline"
                :allowClear="false" :multiple="false" wire:model="working_fiscal_year" wire:key.defer='filter_fiscal_year0' class="w-15"></x-select>
    @endsection
    @section('breadcrumbs')
        <li class="flex">{{ __('sales.reports') }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ __('sales.dashboard') }}</li>
    @endsection
    <div class="flex h-full overflow-y-auto">
        <div class="flex flex-col w-full h-full">
            @if (length($customers) > 0)
                <div class="flex flex-row lg:flex-nowrap flex-wrap w-full h-auto mb-2">
                    <div class="flex lg:w-1/2 lg:mr-2 w-full" x-data="createPieChart(@js($customers), 'Ranking clientes')" wire:key="customer_{{ now() }}">
                        <div class="relative h-[280px] w-full">
                            <div x-ref="chart" class="rounded-lg bg-white"></div>
                        </div>
                    </div>
                    <div class="flex lg:w-1/2 w-full" x-data="createPieChart(@js($companies), 'Fact. empresas')" wire:key="companies_{{ now() }}">
                        <div class="relative h-[280px] w-full">
                            <div x-ref="chart" class="rounded-lg bg-white"></div>
                        </div>
                    </div>
                </div>
                <div class="flex flex-row w-full">
                    <div class="flex w-full" x-data="createLineChart(@js($year_billing), 'Histórico facturación')" wire:key="billing_{{ now() }}">
                        <div class="relative h-[280px] w-full">
                            <div x-ref="chart" class="rounded-lg bg-white"></div>
                        </div>
                    </div>
                </div>
            @else
                <div class="w-full">
                    <div class="alert bg-primary-300 text-white mt-3 text-center">
                        {{ __('sales.no_invoices') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
    @section('js-scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        let Euro = new Intl.NumberFormat('es-ES', {
                style: 'currency',
                currency: 'EUR',
            });
        function createPieChart(data, title) {
            return {
                color: "20, 83, 136",
                datapie: data,
                title: title,
                init() {
                    chart = new ApexCharts(this.$refs.chart, this.options)
                    chart.render()
                    this.$watch('datapie', () => {
                        chart.updateOptions(this.options)
                    })
                },
                get options() {
                    return {
                        series: Object.values(this.datapie),
                        chart: {
                            height: 250,
                            width: '80%',
                            type: 'pie',
                        },
                        labels: Object.keys(this.datapie),
                        tooltip: {
                            y: {
                                formatter: function(value, { series, seriesIndex, dataPointIndex, w }) {
                                    return Euro.format(value)
                                }
                            }
                        },
                        colors: [
                            '#2E93fA', '#66DA26', '#546E7A', '#E91E63', '#FF9800', '#2E294E',
                            'rgba(' + this.color + ',0.9)',
                            'rgba(' + this.color + ',0.8)',
                            'rgba(' + this.color + ',0.7)',
                            'rgba(' + this.color + ',0.6)',
                            'rgba(' + this.color + ',0.5)',
                            'rgba(' + this.color + ',0.4)',
                            'rgba(' + this.color + ',0.3)',
                            'rgba(' + this.color + ',0.2)',
                            'rgba(' + this.color + ',0.17)',
                            'rgba(' + this.color + ',0.15)',
                        ],
                        legend: {
                            position: 'right',
                            horizontalAlign: 'center',
                            fontSize: '12px',
                            fontFamily: 'Helvetica, Arial',
                            fontWeight: 200,
                            width: 280,
                            formatter: function(val, opts) {
                                return [Euro.format(opts.w.globals.series[opts.seriesIndex]), " - ", val.substring(0,18)+((val.length>18) ? '...':''), ]
                            },
                            markers: {
                                width: 14,
                                height: 14,
                                offsetX: -10,
                            },
                        },
                        title: {
                            text: this.title,
                            align: 'left',
                            margin: 10,
                            offsetX: 0,
                            offsetY: 0,
                            floating: false,
                            style: {
                                fontSize:  '14px',
                                fontWeight:  'bold',
                                fontFamily:  undefined,
                                color:  '#263238'
                            },
                        },
                        stroke: {
                            show: true,
                            curve: 'smooth',
                            lineCap: 'butt',
                            colors: undefined,
                            width: 1,
                            dashArray: 0,
                        },
                        responsive: [{
                            breakpoint: 480,
                            options: {
                                chart: {
                                    width: 200
                                },
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }]
                    };
                }
            }
        }
        function createLineChart(data, title) {
            return {
                color: "20, 83, 136",
                dataline: data,
                title: title,
                init() {
                    chart = new ApexCharts(this.$refs.chart, this.options)
                    chart.render()
                    this.$watch('dataline', () => {
                        chart.updateOptions(this.options)
                    })
                },
                get options() {
                    return {
                        series: Object.values(this.dataline),
                        xaxis: {
                            type: 'datetime'
                        },
                        yaxis: {
                            labels: {
                                formatter: function(value) {
                                    return Euro.format(value)
                                }
                            }
                        },
                        chart: {
                            toolbar: {
                                show: false,
                            },
                            height: 300,
                            width: '80%',
                            type: 'line',
                        },
                        labels: Object.keys(this.dataline),
                        tooltip: {
                            followCursor: true,
                            x: {
                                show: true,
                                format: 'yyyy',
                            },
                            y: {
                                formatter: function(value, { series, seriesIndex, dataPointIndex, w }) {
                                    return Euro.format(value)
                                },
                            }
                        },
                        colors: [
                            '#2E93fA', '#66DA26', '#546E7A', '#E91E63', '#FF9800', '#2E294E',
                            'rgba(' + this.color + ',0.9)',
                            'rgba(' + this.color + ',0.8)',
                            'rgba(' + this.color + ',0.7)',
                            'rgba(' + this.color + ',0.6)',
                            'rgba(' + this.color + ',0.5)',
                            'rgba(' + this.color + ',0.4)',
                            'rgba(' + this.color + ',0.3)',
                            'rgba(' + this.color + ',0.2)',
                            'rgba(' + this.color + ',0.17)',
                            'rgba(' + this.color + ',0.15)',
                        ],
                        legend: {
                            position: 'right',
                            horizontalAlign: 'center',
                            fontSize: '13px',
                            fontFamily: 'Helvetica, Arial',
                            fontWeight: 200,
                            width: 280,
                            markers: {
                                width: 14,
                                height: 14,
                                offsetX: -10,
                            },
                        },
                        title: {
                            text: this.title,
                            align: 'left',
                            margin: 10,
                            offsetX: 0,
                            offsetY: 0,
                            floating: false,
                            style: {
                                fontSize:  '14px',
                                fontWeight:  'bold',
                                fontFamily:  undefined,
                                color:  '#263238'
                            },
                        },
                        stroke: {
                            show: true,
                            curve: 'smooth',
                            lineCap: 'butt',
                            colors: undefined,
                            width: 3,
                            dashArray: 0,
                        },
                        responsive: [{
                            breakpoint: 480,
                            options: {
                                chart: {
                                    width: 200
                                },
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }]
                    };
                }
            }
        }
    </script>
    @endsection
</x-app.documents>

