<!-- Add Transaction Wizard Modal -->
<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <form id="addForm" class="modal-content">
            @csrf

            <div class="modal-header">
                <h3 class="modal-title">New Transaction Wizard</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <!-- Hidden Fields -->
                <input type="hidden" name="staff_id" value="{{ auth()->user()->id }}">
                <input type="hidden" id="load" name="load">
                <input type="hidden" id="total_amount" name="total_amount">

                <!-- Step 1: Customer & Date -->
                <div id="step1" class="wizard-step active">
                    <h5><strong>Step 1:</strong> Customer Information</h5>
                    <hr>
                    <div class="mb-3">
                        <label>Transaction Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="transaction_date" value="{{ date('Y-m-d') }}"
                            readonly>
                    </div>
                    <div class="mb-3">
                        <label>Customer <span class="text-danger">*</span></label>
                        <select class="form-control select2" id="add_customer_id" name="customer_id" required>
                            <option value="">Select Customer</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->fullname }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-primary" id="next1">Next</button>
                    </div>
                </div>

                <!-- Step 2: Service, Kilograms & Item -->
                <div id="step2" class="wizard-step" style="display:none;">
                    <h5><strong>Step 2:</strong> Service & Laundry Details</h5>
                    <hr>

                    <div class="mb-3">
                        <label>Service <span class="text-danger">*</span></label>
                        <select class="form-control select2" id="add_service_id" name="service_id" required>
                            <option value="">Select Service</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" data-price="{{ $service->price }}"
                                    data-kg="{{ $service->kilograms }}">
                                    {{ $service->name }} (₱{{ number_format($service->price, 2) }} /
                                    {{ $service->kilograms }}kg)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Kilograms <span class="text-danger">*</span></label>
                        <input type="number" step="0.5" min="0.5" class="form-control" id="add_kilograms"
                            name="kilograms" required>
                    </div>

                    <div class="mb-3">
                        <label>Item (Detergent, Fabric Conditioner, etc.) <span class="text-danger">*</span></label>
                        <select class="form-control select2" id="add_item_id" name="item_id" required>
                            <option value="">Select Item</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}">{{ $item->item_name }} ({{ $item->unit }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="alert alert-info text-center fw-bold" id="totalPreview" style="display:none;">
                        Estimated Load: <span id="preview_load">-</span> |
                        Total Amount: <span id="preview_total">₱0.00</span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" id="prev2">Previous</button>
                        <button type="button" class="btn btn-primary" id="next2">Next</button>
                    </div>
                </div>

                <!-- Step 3: Billing Summary -->
                <div id="step3" class="wizard-step" style="display:none;">
                    <h5><strong>Step 3:</strong> Review Billing Summary</h5>
                    <hr>
                    <div class="card border-primary mb-4">
                        <div class="card-body">
                            <h6 class="text-primary">Confirm Your Transaction</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td><strong>Customer</strong></td>
                                    <td id="summary_customer">-</td>
                                </tr>
                                <tr>
                                    <td><strong>Service</strong></td>
                                    <td id="summary_service">-</td>
                                </tr>
                                <tr>
                                    <td><strong>Kilograms</strong></td>
                                    <td id="summary_kg">-</td>
                                </tr>
                                <tr>
                                    <td><strong>Item</strong></td>
                                    <td id="summary_item">-</td>
                                </tr>
                                <tr>
                                    <td><strong>Estimated Load</strong></td>
                                    <td id="summary_load" class="text-info fw-bold">-</td>
                                </tr>
                                <tr class="table-active">
                                    <td><strong>Total Amount</strong></td>
                                    <td id="summary_total" class="display-6 text-success">₱0.00</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" id="prev3">Previous</button>
                        <button type="button" class="btn btn-success btn-lg" id="next3">Proceed to
                            Payment</button>
                    </div>
                </div>

                <!-- Step 4: Payment Method -->
                <div id="step4" class="wizard-step" style="display:none;">
                    <h5><strong>Step 4:</strong> Choose Payment Method</h5>
                    <hr>
                    <div class="text-center mb-4">
                        <h4>Total to Pay: <span id="final_total" class="text-success fw-bold">₱0.00</span></h4>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="form-check text-center p-4 border rounded hover-shadow">
                                <input class="form-check-input" type="radio" name="payment_method" id="cash"
                                    value="cash" checked>
                                <label class="form-check-label d-block mt-2" for="cash">
                                    <i class="bi bi-cash-stack fs-1 text-success"></i><br>Cash
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check text-center p-4 border rounded hover-shadow">
                                <input class="form-check-input" type="radio" name="payment_method" id="gcash"
                                    value="gcash">
                                <label class="form-check-label d-block mt-2" for="gcash">
                                    <i class="bi bi-qr-code-scan fs-1 text-primary"></i><br>GCash
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check text-center p-4 border rounded hover-shadow">
                                <input class="form-check-input" type="radio" name="payment_method" id="paymaya"
                                    value="paymaya">
                                <label class="form-check-label d-block mt-2" for="paymaya">
                                    <i class="bi bi-credit-card fs-1 text-warning"></i><br>PayMaya
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-secondary" id="prev4">Previous</button>
                        <button type="button" class="btn btn-primary btn-lg" id="submit">Create
                            Transaction</button>
                    </div>
                </div>

                <!-- Step 5: QR Code (Fixed!) -->
                <div id="step5" class="wizard-step text-center" style="display:none;">
                    <h5><strong>Scan to Pay with GCash / PayMaya</strong></h5>
                    <hr>
                    <div id="qrContainer" class="d-inline-block p-4 bg-white rounded shadow"></div>
                    <div class="mt-4">
                        <p class="text-muted">Show this QR code to the customer</p>
                        <h5>Amount: <span class="text-success fw-bold" id="qr_amount">₱0.00</span></h5>
                    </div>
                    <div class="alert alert-success mt-3">
                        Transaction created successfully!<br>
                        Waiting for payment confirmation...
                    </div>
                    <button type="button" class="btn btn-lg btn-primary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>
