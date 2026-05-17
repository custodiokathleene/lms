<!DOCTYPE html>
<html>

<head>
    <title>Sales Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2,
        h4 {
            margin: 0;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .mb-3 {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 6px;
        }

        th {
            background: #f2f2f2;
        }

        .summary-box {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="text-center mb-3">
        <h2>Sales Report ({{ $period }})</h2>
        <small>
            @if ($period === 'Custom')
                {{ $start }} - {{ $end }}
            @else
                As of {{ now()->format('F d, Y') }}
            @endif
        </small>
    </div>

    <!-- Summary -->
    <div class="summary-box">
        <strong>Summary</strong>
        <table>
            <tr>
                <td>Daily Income</td>
                <td class="text-right">₱{{ number_format($metrics['dailyIncome'], 2) }}</td>
            </tr>
            <tr>
                <td>Monthly Income</td>
                <td class="text-right">₱{{ number_format($metrics['monthlyIncome'], 2) }}</td>
            </tr>
            <tr>
                <td>Yearly Income</td>
                <td class="text-right">₱{{ number_format($metrics['yearlyIncome'], 2) }}</td>
            </tr>
            <tr>
                <td>Total Transactions</td>
                <td class="text-right">{{ $metrics['transactionCount'] }}</td>
            </tr>
        </table>
    </div>

    <!-- Status Distribution -->
    <h4>Status Distribution</h4>
    <table>
        <thead>
            <tr>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($statusDistribution as $status => $count)
                <tr>
                    <td>{{ $status }}</td>
                    <td class="text-right">{{ $count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>

    <!-- Top Services -->
    <h4>Top Services</h4>
    <table>
        <thead>
            <tr>
                <th>Service</th>
                <th class="text-right">Revenue</th>
                <th class="text-center">Quantity</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($topServices as $service)
                <tr>
                    <td>{{ $service['name'] }}</td>
                    <td class="text-right">₱{{ number_format($service['revenue'], 2) }}</td>
                    <td class="text-center">{{ $service['quantity'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>

    <!-- Transactions -->
    <h4>Transactions</h4>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Date</th>
                <th class="text-right">Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $tx)
                <tr>
                    <td>{{ $tx->transaction_number }}</td>
                    <td>
                        {{ $tx->customer->first_name }}
                        {{ $tx->customer->last_name }}
                    </td>
                    <td>{{ $tx->transaction_date }}</td>
                    <td class="text-right">₱{{ number_format($tx->total_amount, 2) }}</td>
                    <td>{{ $tx->transaction_status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>

    <div class="text-right">
        Generated on {{ now()->format('F d, Y h:i A') }}
    </div>

</body>

</html>
