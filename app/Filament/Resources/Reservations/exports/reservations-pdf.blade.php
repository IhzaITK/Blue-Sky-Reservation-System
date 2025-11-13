<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background: #f2f2f2; }
        h2 { text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h2>Reservation Report</h2>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Restaurant</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Time</th>
            <th>People</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody>
        @foreach($reservations as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->restaurant->name ?? '-' }}</td>
                <td>{{ $r->customer_name }}</td>
                <td>{{ $r->date }}</td>
                <td>{{ $r->time }}</td>
                <td>{{ $r->people_count }}</td>
                <td>{{ ucfirst($r->status) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
