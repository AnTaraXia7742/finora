<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Financial Report</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th,
        table td{
            border:1px solid #000;
            padding:8px;
        }

        table th{
            background:#f3f4f6;
        }

        .right{
            text-align:right;
        }

        .center{
            text-align:center;
        }

    </style>

</head>

<body>

<h2>Financial Report</h2>

<table>

    <thead>

        <tr>

            <th>Date</th>

            <th>Title</th>

            <th>Category</th>

            <th>Type</th>

            <th>Amount</th>

        </tr>

    </thead>

    <tbody>

        @foreach($transactions as $transaction)

        <tr>

            <td>

                {{ $transaction->transaction_date->format('d M Y') }}

            </td>

            <td>

                {{ $transaction->title }}

            </td>

            <td>

                {{ $transaction->category->name }}

            </td>

            <td class="center">

                {{ ucfirst($transaction->type) }}

            </td>

            <td class="right">

                Rp {{ number_format($transaction->amount,0,',','.') }}

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

</body>

</html>