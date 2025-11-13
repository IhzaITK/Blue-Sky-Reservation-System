<table>
    <thead>
        <tr>
            <th>Restaurant</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Time</th>
            <th>People</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($reservations as $r)
            <tr>
                <td>{{ $r->restaurant->name ?? '-' }}</td>
                <td>{{ $r->customer_name }}</td>
                <td>{{ $r->date }}</td>
                <td>{{ $r->time }}</td>
                <td>{{ $r->people_count }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
 