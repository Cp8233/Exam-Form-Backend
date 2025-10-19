<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Payment Receipt</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
        }

        .receipt {
            border: 1px solid #444;
            padding: 20px;
            width: 600px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        td {
            padding: 5px;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <div class="receipt">
        <div class="header">
            <h2>Exam Payment Receipt</h2>
            <p>Date: {{ $date }}</p>
        </div>
        <table>
            <tr>
                <td><strong>Name:</strong></td>
                <td>{{ $exam->full_name }}</td>
            </tr>
            <tr>
                <td><strong>Course:</strong></td>
                <td>{{ $exam->course }}</td>
            </tr>
            <tr>
                <td><strong>Roll No:</strong></td>
                <td>{{ $exam->roll_number }}</td>
            </tr>
            <tr>
                <td><strong>Transaction ID:</strong></td>
                <td>{{ $transaction_id }}</td>
            </tr>
            <tr>
                <td><strong>Amount:</strong></td>
                <td>₹{{ number_format($amount, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Status:</strong></td>
                <td>{{ ucfirst($exam->payment_status) }}</td>
            </tr>
        </table>
    </div>
</body>

</html>