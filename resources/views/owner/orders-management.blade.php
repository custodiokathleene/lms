@extends('layouts.master')

@section('APP-TITLE', 'Transaction List')
@section('active-transactions', 'active')
@section('APP-SUBTITLE', 'Manage Transactions')

@section('APP-STYLES')
    <style>
        .wizard-step {
            display: none;
        }

        .wizard-step.active {
            display: block;
        }

        #qrContainer {
            min-height: 270px;
        }

        .hover-shadow:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }
    </style>
@endsection

@section('APP-CONTENT')
    <div id="toolbar" class="mb-3">
        <button class="btn btn-primary" id="add-new-btn">
            <i class="bi bi-plus-lg"></i> New Transaction
        </button>
    </div>

    <table id="table" data-url="{{ route('transactions.index') }}" data-toolbar="#toolbar">
        <thead>
            <tr>
                <th data-field="id" data-sortable="true">#</th>
                <th data-field="customer_name" data-formatter="customerNameFormatter">Customer</th>
                <th data-field="staff_name" data-formatter="staffNameFormatter">Staff</th>
                <th data-field="transaction_date" data-formatter="dateFormatter">Date</th>
                <th data-field="transaction_status" data-formatter="statusFormatter">Status</th>
                <th data-field="total_amount" data-formatter="priceFormatter">Total</th>
                <th data-field="payment_status" data-formatter="paymentStatusFormatter">Payment</th>
                <th data-field="transaction_items" data-formatter="servicesFormatter">Services</th>
                <th data-field="action" data-formatter="getActionFormatter">Action</th>
            </tr>
        </thead>
    </table>

@endsection

@section('APP-SCRIPT')
    @include('transactions.add-modal')
    @include('transactions.update-modal')
    @include('transactions.view-modal')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script type="text/javascript">
        var dataId;
        let currentStep = 1;

        // ==================== TABLE FORMATTERS ====================
        function customerNameFormatter(value, row) {
            return row.customer ? `${row.customer.first_name} ${row.customer.last_name}` : 'N/A';
        }

        function staffNameFormatter(value, row) {
            return row.staff ? `${row.staff.first_name} ${row.staff.last_name}` : 'Unassigned';
        }

        function dateFormatter(value) {
            return value ? new Date(value).toLocaleDateString('en-US', {
                month: 'short',
                day: '2-digit',
                year: 'numeric'
            }) : 'N/A';
        }

        function priceFormatter(value) {
            return value ? `₱${parseFloat(value).toFixed(2)}` : 'N/A';
        }

        function servicesFormatter(value, row) {
            if (!row.transaction_items?.length) return 'None';
            const services = row.transaction_items.map(i => i.service ? `${i.service.name} (${i.service.kilograms}kg)` :
                'N/A');
            return services.length > 2 ?
                `<span title="${services.join(', ')}">${services.slice(0,2).join(', ')} (+${services.length-2} more)</span>` :
                services.join(', ');
        }

        function statusFormatter(value) {
            const map = {
                'pending': 'bg-warning',
                'in progress': 'bg-info',
                'completed': 'bg-success',
                'picked up': 'bg-primary',
                'cancelled': 'bg-danger'
            };
            let status = (value || '').toString().toLowerCase();
            if (status === 'completed') {
                status = 'Picked Up';
            } else if (status === 'picked up') {
                status = 'Completed';
            }
            return `<span class="badge ${map[status] || 'bg-secondary'} text-white px-3 py-2">
  ${status ? status.charAt(0).toUpperCase() + status.slice(1) : 'N/A'}
</span>`;

        }

        function paymentStatusFormatter(value) {
            const map = {
                'unpaid': 'bg-danger',
                'paid': 'bg-success',
                'partial': 'bg-warning'
            };
            const status = (value || '').toString().toLowerCase();
            return `<span class="badge ${map[status] || 'bg-secondary'} text-white px-3 py-2">${value || 'N/A'}</span>`;
        }

        function getActionFormatter(value, row) {
            if (!row?.id) return '<span class="text-muted">No actions</span>';
            const status = (row.transaction_status || '').toString().trim();
            const canEdit = status === 'Pending';
            let items =
                `<li><a class="dropdown-item" href="#" onclick="viewData(${row.id})"><i class="bi bi-eye"></i> View</a></li>`;
            if (canEdit) items +=
                `<li><a class="dropdown-item" href="#" onclick="editData(${row.id})"><i class="bi bi-pencil"></i> Edit</a></li>`;
            if ((row.payment_status || '').toLowerCase() === 'unpaid') items +=
                `<li><a class="dropdown-item" href="#" onclick="payTransaction(${row.id})"><i class="bi bi-cash-coin"></i> Pay</a></li>`;

            const options = {
                'Pending': [{
                    l: 'Mark In Progress',
                    s: 'In Progress',
                    i: 'bi-play-fill'
                }, {
                    l: 'Cancel',
                    s: 'Cancelled',
                    i: 'bi-x-circle-fill'
                }],
                'In Progress': [{
                    l: 'Mark Ready to Pickup',
                    s: 'Completed',
                    i: 'bi-check-lg'
                }],
                'Completed': [{
                    l: 'Mark Completed',
                    s: 'Picked Up',
                    i: 'bi-box-arrow-up'
                }]
            };
            (options[status] || []).forEach(o => {
                items +=
                    `<li><a class="dropdown-item change-status" href="#" data-id="${row.id}" data-status="${o.s}"><i class="bi ${o.i}"></i> ${o.l}</a></li>`;
            });

            return `<div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end">${items}</ul>
                </div>`;
        }

        // ==================== MODAL ACTIONS ====================
        function viewData(id) {
            $.get(`{{ route('transactions.index') }}/${id}`, res => {
                const d = res.content || res;
                $('#view-id').text(d.id);
                $('#view-customer').text(d.customer ? `${d.customer.first_name} ${d.customer.last_name}` : 'N/A');
                $('#view-staff').text(d.staff ? `${d.staff.first_name} ${d.staff.last_name}` : 'Unassigned');
                $('#view-transaction_date').text(d.transaction_date ? new Date(d.transaction_date)
                    .toLocaleDateString('en-US', {
                        month: 'short',
                        day: '2-digit',
                        year: 'numeric'
                    }) : 'N/A');
                $('#view-transaction_status').text(d.transaction_status || 'N/A');
                $('#view-payment_status').text(d.payment_status || 'N/A');
                $('#view-total_amount').text(d.total_amount ? `₱${parseFloat(d.total_amount).toFixed(2)}` : 'N/A');

                const tbody = $('#view-order-items-table tbody').empty();
                if (d.transaction_items?.length) {
                    d.transaction_items.forEach(item => {
                        const logs = item.item_logs?.length ? item.item_logs.map(l =>
                            `${l.item.item_name} (${l.quantity} ${l.item.unit})`).join(', ') : 'None';
                        tbody.append(`<tr>
                        <td>${item.service?.name || 'N/A'}</td>
                        <td>${item.kilograms || 'N/A'}</td>
                        <td>₱${parseFloat(item.service?.price || 0).toFixed(2)}</td>
                        <td>${item.quantity || 'N/A'}</td>
                        <td>${logs}</td>
                        <td>₱${parseFloat(item.subtotal || 0).toFixed(2)}</td>
                    </tr>`);
                    });
                } else tbody.append('<tr><td colspan="6" class="text-center">No items</td></tr>');
                $('#viewModal').modal('show');
            });
        }

        function editData(id) {
            $.get(`{{ route('transactions.index') }}/${id}`, res => {
                const d = res.content;
                const item = d.transaction_items[0];
                dataId = d.id;

                $('#update_customer_id').val(d.customer_id).trigger('change');
                $('#update_transaction_date').val(d.transaction_date);
                $('#update_transaction_status').val(d.transaction_status).trigger('change');
                $('#update_payment_status').val(d.payment_status).trigger('change');

                if (item) {
                    $('#update_service_id').val(item.service_id).trigger('change');
                    $('#update_kilograms').val(item.kilograms);
                    $('#update_load').val(item.quantity);
                    $('#update_total_amount').val(d.total_amount);
                    if (item.item_logs?.length) $('#update_item_id').val(item.item_logs[0].item_id).trigger(
                        'change');
                }
                $('#updateModal').modal({
                    backdrop: 'static',
                    keyboard: false
                }).modal('show');
            });
        }

        function payTransaction(id) {
            $.get(`/transactions/${id}/getPayment`, res => {
                if (res.success && res.data?.checkout_url) {
                    Swal.fire({
                        title: 'Scan to Pay',
                        html: `<div id="swalQr" class="d-flex justify-content-center my-4"></div><p><a href="${res.data.checkout_url}" target="_blank">Click here if QR doesn't load</a></p>`,
                        didOpen: () => new QRCode(document.getElementById('swalQr'), res.data.checkout_url),
                        width: 450,
                        showCloseButton: true,
                        showConfirmButton: false
                    });
                } else toastr.error('No payment session found');
            });
        }

        // ==================== WIZARD LOGIC ====================
        function showStep(step) {
            $('.wizard-step').hide();
            $('#step' + step).show();
            currentStep = step;
        }

        function updateBillingSummary() {
            $('#summary_customer').text($('#add_customer_id option:selected').text() || '-');
            $('#summary_service').text($('#add_service_id option:selected').text().split(' (')[0] || '-');
            $('#summary_kg').text($('#add_kilograms').val() ? $('#add_kilograms').val() + ' kg' : '-');
            $('#summary_item').text($('#add_item_id option:selected').text() || '-');
            $('#summary_load').text($('#load').val() ? $('#load').val() + ' load(s)' : '-');
            $('#summary_total, #final_total, #qr_amount').text('₱' + parseFloat($('#total_amount').val() || 0).toFixed(2));
        }

        function calculateTotal() {
            const serviceId = $('#add_service_id').val();
            const kg = parseFloat($('#add_kilograms').val()) || 0;
            if (!serviceId || kg <= 0) {
                $('#totalPreview').hide();
                return;
            }

            $.post('/transactions/getTotalAmount', {
                service: serviceId,
                kilograms: kg,
                _token: '{{ csrf_token() }}'
            }, res => {
                $('#load').val(res.load);
                $('#total_amount').val(res.totalAmount);
                $('#preview_load').text(res.load + ' load(s)');
                $('#preview_total').text('₱' + parseFloat(res.totalAmount).toFixed(2));
                $('#totalPreview').show();
            });
        }

        function generateQRCode(url) {
            $('#qrContainer').empty();
            setTimeout(() => {
                new QRCode(document.getElementById("qrContainer"), {
                    text: url,
                    width: 256,
                    height: 256,
                    colorDark: "#000",
                    colorLight: "#fff"
                });
            }, 150);
        }

        // Check if device is mobile
        function isMobile() {
            return window.innerWidth <= 576;
        }

        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap4',
                width: '100%'
            });

            // Initialize Bootstrap Table
            $('#table').bootstrapTable('destroy').bootstrapTable({
                exportDataType: 'all',
                exportTypes: ['json', 'csv', 'txt', 'excel'],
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
                showCustomView: isMobile(),
                formatNoMatches: function() {
                    return '<div class="text-center p-4">No data found.</div>';
                },
                formatLoadingMessage: function() {
                    return '<div class="text-center"><span class="spinner-border spinner-border-sm"></span> Loading...</div>';
                },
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
            });

            // Toggle custom view on window resize
            $(window).on('resize', function() {
                $('#table').bootstrapTable('toggleCustomView', isMobile());
            });

            // Navigation
            $('#next1').on('click', () => $('#add_customer_id').val() ? showStep(2) : toastr.warning(
                'Please select a customer'));
            $('#prev2, #prev3, #prev4').on('click', () => showStep(currentStep - 1));
            $('#next3').on('click', () => showStep(4));
            $('#add_kilograms, #add_service_id').on('input change', calculateTotal);

            $('#next2').on('click', function() {
                if ($('#add_service_id').val() && $('#add_kilograms').val() && $('#add_item_id').val()) {
                    calculateTotal();
                    updateBillingSummary();
                    showStep(3);
                } else {
                    toastr.warning('Please complete all fields in this step');
                }
            });

            $('#submit').on('click', function() {
                $('#addForm').append('<input type="hidden" name="transaction_status" value="Pending">');

                Swal.fire({
                    title: 'Create Transaction?',
                    text: 'Total Amount: ₱' + parseFloat($('#total_amount').val() || 0).toFixed(2),
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Create!'
                }).then(r => {
                    if (!r.isConfirmed) return;

                    $.post({
                        url: '{{ route('transactions.store') }}',
                        data: $('#addForm').serialize(),
                        success: res => {
                            const id = res.content.id;
                            $('#table').bootstrapTable('refresh');
                            const method = $('input[name="payment_method"]:checked')
                                .val();

                            if (method === 'cash') {
                                toastr.success('Transaction created & paid in cash!');
                                $('#addModal').modal('hide');
                            } else {
                                $.post({
                                    url: `/transactions/${id}/payment`,
                                    data: {
                                        payment_method: method,
                                        _token: '{{ csrf_token() }}'
                                    },
                                    success: pr => {
                                        if (pr.success && pr.data?.session
                                            ?.checkout_url) {
                                            showStep(5);
                                            generateQRCode(pr.data.session
                                                .checkout_url);
                                            toastr.success(
                                                'Transaction created! Show QR code to customer.'
                                            );
                                        } else {
                                            toastr.error(
                                                'Failed to create payment session'
                                            );
                                        }
                                    },
                                    error: () => toastr.error('Payment failed')
                                });
                            }
                        },
                        error: function(xhr) {
                            let message = 'Failed to create transaction';

                            if (xhr.responseJSON) {
                                if (xhr.responseJSON.details) {
                                    message = xhr.responseJSON.details;
                                } else if (xhr.responseJSON.message) {
                                    message = xhr.responseJSON.message;
                                }
                            }

                            toastr.error(message);
                        }
                    });
                });
            });

            $('#add-new-btn').on('click', function() {
                $('#addForm')[0].reset();
                $('#totalPreview, #qrContainer').hide().empty();
                $('.select2').val(null).trigger('change');
                showStep(1);
                $('#addModal').modal({
                    backdrop: 'static',
                    keyboard: false
                }).modal('show');
            });

            // Recalculate total in edit modal
            $('#update_kilograms').on('change', function() {
                const service = $('#update_service_id').val();
                const kg = $(this).val();
                if (service && kg) {
                    $.post('/transactions/getTotalAmount', {
                        service,
                        kilograms: kg,
                        _token: '{{ csrf_token() }}'
                    }, res => {
                        $('#update_total_amount').val(res.totalAmount);
                        $('#update_load').val(res.load);
                    });
                }
            });

            // Status change
            $(document).on('click', '.change-status', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const status = $(this).data('status');
                $.ajax({
                    url: `{{ route('transactions.index') }}/${id}/status`,
                    method: 'PATCH',
                    data: {
                        status,
                        _token: '{{ csrf_token() }}'
                    },
                    success: () => {
                        $('#table').bootstrapTable('refresh');
                        toastr.success('Status updated to ' + status);
                    }
                });
            });

            $('#updateForm').validate({
                rules: {
                    customer_id: {
                        required: true
                    },
                    transaction_date: {
                        required: true
                    },
                    transaction_status: {
                        required: true
                    },
                    payment_status: {
                        required: true
                    },
                    'transaction_items[0][service_id]': {
                        required: true
                    },
                    'transaction_items[0][quantity]': {
                        required: true,
                        number: true,
                        min: 1
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-group').append(error);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    Swal.fire({
                        title: "Confirm Update",
                        text: "Are you sure you want to update this transaction?",
                        icon: "info",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes",
                        cancelButtonText: "No",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                method: 'PUT',
                                url: `{{ route('transactions.index') }}/${dataId}`,
                                data: $(form).serialize(),
                                dataType: 'json',
                                cache: false,
                                success: function(response) {
                                    $('#updateModal').modal('hide');
                                    $('#table').bootstrapTable(
                                        'refresh');
                                    $(form).trigger('reset');
                                    toastr.success(response.message ||
                                        'Transaction updated successfully'
                                    );
                                },
                                error: function(xhr) {
                                    toastr.error(
                                        'Error updating transaction: ' +
                                        (xhr.responseJSON
                                            ?.message ||
                                            'Unknown error'));
                                }
                            });
                        }
                    });
                }
            });
        });
    </script>
@endsection
