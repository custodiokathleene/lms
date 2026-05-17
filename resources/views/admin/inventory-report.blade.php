@extends('layouts.master')

@section('APP-TITLE')
    Inventory Report
@endsection
@section('active-inventory')
    active
@endsection
@section('APP-SUBTITLE')
    Real-time Inventory Overview
@endsection

@section('APP-STYLES')
    <style>
        .metric-card .card-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem;
        }

        .icon-circle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .filter-card {
            background: #f8f9fa;
            border-radius: 0.75rem;
        }
    </style>
@endsection

@section('APP-CONTENT')
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">@yield('APP-SUBTITLE')</h3>
            </div>

            <div class="card-body">
                <!-- Filter -->
                <div class="card filter-card mb-4">
                    <div class="card-body">
                        <form id="filterForm">
                            <div class="row align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Stock Filter</label>
                                    <select class="form-select select2" name="low_stock" id="low_stock">
                                        <option value="all">All Items</option>
                                        <option value="low">Low Stock Only (≤ 10)</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary w-100">
                                        Apply Filter
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Metrics -->
                <div class="row g-4 mb-5">
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm metric-card h-100">
                            <div class="card-body">
                                <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                                    <i class="bi bi-box-seam fs-3"></i>
                                </div>
                                <div class="text-end">
                                    <h6 class="text-muted mb-1">Total Items</h6>
                                    <h2 class="fw-bold text-dark mb-0" id="total-items">-</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm metric-card h-100">
                            <div class="card-body">
                                <div class="icon-circle bg-warning bg-opacity-10 text-warning">
                                    <i class="bi bi-exclamation-triangle fs-3"></i>
                                </div>
                                <div class="text-end">
                                    <h6 class="text-muted mb-1">Low Stock Items</h6>
                                    <h2 class="fw-bold text-danger mb-0" id="low-stock-items">-</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-5">
                    <!-- Items Table -->
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Current Stock Levels</h5>
                                <button onclick="loadData()" class="btn btn-sm btn-outline-primary">
                                    Refresh
                                </button>
                            </div>
                            <div class="card-body p-0">
                                <table id="itemsTable" class="table table-hover mb-0" data-toggle="table"
                                    data-pagination="true" data-page-size="10" data-search="true" data-show-columns="true"
                                    data-show-refresh="false" data-sticky-header="true">
                                    <thead class="">
                                        <tr>
                                            <th data-field="id" data-width="80">#</th>
                                            <th data-field="item_name" data-sortable="true">Item Name</th>
                                            <th data-field="quantity" data-sortable="true" data-align="center">Qty</th>
                                            <th data-field="unit" data-align="center">Unit</th>
                                            <th data-field="quantity" data-formatter="stockStatusFormatter"
                                                data-align="center">Status</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Logs -->
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header">
                                <h5 class="mb-0">Recent Activity</h5>
                            </div>
                            <div class="card-body p-0">
                                <table id="logsTable" class="table table-sm table-hover mb-0" data-toggle="table"
                                    data-pagination="true" data-page-size="8" data-search="false">
                                    <thead class="">
                                        <tr>
                                            <th data-field="item_name">Item</th>
                                            <th data-field="change_type" data-formatter="typeBadge" data-width="80"
                                                data-align="center">Type</th>
                                            <th data-field="quantity" data-align="center">Qty</th>
                                            <th data-field="staff_name" data-width="120">Staff</th>
                                            <th data-field="log_date" data-width="140">When</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('APP-SCRIPT')
    <script>
        const THRESHOLD = 10;

        function stockStatusFormatter(value) {
            if (value <= THRESHOLD) {
                return '<span class="badge bg-danger">Low Stock</span>';
            }
            return '<span class="badge bg-success">In Stock</span>';
        }

        function typeBadge(value) {
            const color = value === 'In' ? 'success' : 'danger';
            const icon = value === 'In' ? '↑' : '↓';
            return `<span class="badge bg-${color}">${icon} ${value}</span>`;
        }

        function loadData() {
            const params = $('#filterForm').serialize();

            $.get('{{ route('admin.inventoryReport') }}', params)
                .done(res => {
                    $('#itemsTable').bootstrapTable('load', res.items);
                    $('#logsTable').bootstrapTable('load', res.recentLogs);
                    $('#total-items').text(res.totalItems);
                    $('#low-stock-items').text(res.lowStockItems);
                    $('#low_stock').val(res.lowStockFilter);
                })
                .fail(() => toastr.error('Failed to load inventory data'));
        }

        $(function() {
            $('.select2').select2({
                theme: 'bootstrap4',
                minimumResultsForSearch: Infinity
            });

            $('#itemsTable, #logsTable').bootstrapTable('destroy').bootstrapTable({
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

            $('#filterForm').on('submit', e => {
                e.preventDefault();
                loadData();
            });

            // Initial load
            loadData();
        });
    </script>
@endsection
