@extends('layouts.master')

@section('APP-TITLE')
    Sales Report
@endsection
@section('active-sales')
    active
@endsection
@section('APP-SUBTITLE')
    Sales & Revenue Dashboard
@endsection

@section('APP-STYLES')
    <style>
        .metric-card .card-body {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .icon-circle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
@endsection

@section('APP-CONTENT')
    <!-- Filter -->
    <div class="card bg-light mb-4">
        <div class="card-body">
            <form id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label>Period</label>
                        <select class="form-select select2" name="period" id="period">
                            <option value="daily">Today</option>
                            <option value="monthly" selected>This Month</option>
                            <option value="yearly">This Year</option>
                            <option value="custom">Custom Range</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Start Date</label>
                        <input type="date" class="form-control" name="start_date" value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-3" id="endDateGroup" style="display: none;">
                        <label>End Date</label>
                        <input type="date" class="form-control" name="end_date" value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Metrics -->
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm metric-card">
                <div class="card-body">
                    <div class="icon-circle bg-success bg-opacity-10 text-success"><i
                            class="bi bi-currency-dollar fs-3"></i></div>
                    <div class="text-end">
                        <small class="text-muted">Daily Income</small>
                        <h3 class="mb-0" id="daily-income">₱0.00</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm metric-card">
                <div class="card-body">
                    <div class="icon-circle bg-primary bg-opacity-10 text-primary"><i class="bi bi-graph-up fs-3"></i>
                    </div>
                    <div class="text-end">
                        <small class="text-muted">Monthly Income</small>
                        <h3 class="mb-0" id="monthly-income">₱0.00</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm metric-card">
                <div class="card-body">
                    <div class="icon-circle bg-info bg-opacity-10 text-info"><i class="bi bi-calendar fs-3"></i>
                    </div>
                    <div class="text-end">
                        <small class="text-muted">Yearly Income</small>
                        <h3 class="mb-0" id="yearly-income">₱0.00</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm metric-card">
                <div class="card-body">
                    <div class="icon-circle bg-warning bg-opacity-10 text-warning"><i class="bi bi-receipt fs-3"></i>
                    </div>
                    <div class="text-end">
                        <small class="text-muted">Total Transactions</small>
                        <h3 class="mb-0" id="transaction-count">0</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Tables -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="mb-0">Transactions</h5>
                    <button onclick="loadData()" class="btn btn-sm btn-outline-primary">Refresh</button>
                </div>
                <div class="card-body p-0">
                    <table id="transactionsTable" class="table table-hover mb-0" data-toggle="table" data-pagination="true"
                        data-page-size="10" data-search="true" data-sticky-header="true">
                        <thead class="">
                            <tr>
                                <th data-field="transaction_number">#ID</th>
                                <th data-field="customer_name">Customer</th>
                                <th data-field="transaction_date">Date</th>
                                <th data-field="total_amount" data-formatter="fmtAmount">Amount</th>
                                <th data-field="transaction_status" data-formatter="fmtStatus">Status</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Status Distribution</h5>
                </div>
                <div class="card-body"><canvas id="statusChart"></canvas></div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Top Services</h5>
                </div>
                <div class="card-body p-0">
                    <table id="topServicesTable" class="table table-sm mb-0" data-toggle="table">
                        <thead class="">
                            <tr>
                                <th>Service</th>
                                <th data-align="right" data-formatter="fmtAmount">Revenue</th>
                                <th data-align="center">Qty</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Revenue Trend (Last 6 Months)</h5>
                </div>
                <div class="card-body"><canvas id="revenueChart" height="100"></canvas></div>
            </div>
        </div>
    </div>
@endsection

@section('APP-SCRIPT')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const fmtAmount = v => `₱${parseFloat(v).toLocaleString('en-PH', {minimumFractionDigits: 2})}`;
        const fmtStatus = v => {
            const map = {
                'Pending': 'warning',
                'In Progress': 'info',
                'Completed': 'success',
                'Picked Up': 'primary',
                'Cancelled': 'danger'
            };
            return `<span class="badge bg-${map[v] || 'secondary'}">${v}</span>`;
        };

        let statusChart, revenueChart;

        function loadData() {
            $.get('{{ route('admin.salesReport') }}', $('#filterForm').serialize())
                .done(res => {
                    const m = res.metrics;
                    $('#daily-income').text(fmtAmount(m.dailyIncome));
                    $('#monthly-income').text(fmtAmount(m.monthlyIncome));
                    $('#yearly-income').text(fmtAmount(m.yearlyIncome));
                    $('#transaction-count').text(m.transactionCount.toLocaleString());

                    $('#transactionsTable').bootstrapTable('load', res.transactions);
                    $('#topServicesTable').bootstrapTable('load', res.topServices);

                    updateCharts(res);
                });
        }

        function updateCharts(data) {
            // Status Pie
            if (statusChart) statusChart.destroy();
            statusChart = new Chart(document.getElementById('statusChart'), {
                type: 'doughnut',
                data: {
                    labels: Object.keys(data.statusDistribution),
                    datasets: [{
                        data: Object.values(data.statusDistribution),
                        backgroundColor: ['#FFC107', '#17A2B8', '#28A745', '#007BFF', '#DC3545']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Revenue Line
            if (revenueChart) revenueChart.destroy();
            revenueChart = new Chart(document.getElementById('revenueChart'), {
                type: 'line',
                data: {
                    labels: data.revenueByMonth.map(x => x.month),
                    datasets: [{
                        label: 'Revenue',
                        data: data.revenueByMonth.map(x => x.total),
                        borderColor: '#007BFF',
                        backgroundColor: 'rgba(0,123,255,0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        $(function() {
            $('.select2').select2({
                theme: 'bootstrap4',
                minimumResultsForSearch: Infinity
            });

            $('#period').on('change', function() {
                $('#endDateGroup').toggle(this.value === 'custom');
            });

            $('#filterForm').on('submit', e => {
                e.preventDefault();
                loadData();
            });

            $('#transactionsTable, #topServicesTable').bootstrapTable('destroy').bootstrapTable({
                filterControl: true,
                stickyHeader: true,
                pagination: true,
                pageSize: 10,
                pageList: [10, 25, 50, 100],
                search: true,
                showColumns: true,
                showRefresh: true,
                showToggle: true,
                sidePagination: 'server',
                cache: true,
                cacheAmount: 100,
                queryParams: function(params) {
                    return {
                        limit: params.limit,
                        page: (params.offset / params.limit) + 1,
                        search: params.search || '',
                        sort: params.sort || '',
                        order: params.order || ''
                    };
                },
                responseHandler: function(res) {
                    return {
                        total: res.pagination.total,
                        rows: res.rows
                    };
                },
                formatNoMatches: function() {
                    return '<div class="text-center p-4">No data found.</div>';
                },
                formatLoadingMessage: function() {
                    return '<div class="text-center"><span class="spinner-border spinner-border-sm"></span> Loading...</div>';
                }
            });
            loadData();
        });
    </script>
@endsection
