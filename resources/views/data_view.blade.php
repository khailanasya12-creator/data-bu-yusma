<!DOCTYPE html>
<html>
<head>
    <title>Data Mobil</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-family: sans-serif; font-size: 14px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #333; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        h1 { font-family: sans-serif; }
    </style>
</head>
<body>

    <h1>Data Mercedes</h1>
    <table>
        <thead>
            <tr>
                <th>Model</th><th>Year</th><th>Price</th><th>Transmission</th>
                <th>Mileage</th><th>FuelType</th><th>Tax</th><th>MPG</th><th>Engine Size</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataMerc as $m)
            <tr>
                <td>{{ $m->model }}</td>
                <td>{{ $m->year }}</td>
                <td>{{ $m->price }}</td>
                <td>{{ $m->transmission }}</td>
                <td>{{ $m->mileage }}</td>
                <td>{{ $m->fuelType }}</td>
                <td>{{ $m->tax }}</td>
                <td>{{ $m->mpg }}</td>
                <td>{{ $m->engineSize }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h1>Data BMW</h1>
    <table>
        <thead>
            <tr>
                <th>Model</th><th>Year</th><th>Price</th><th>Transmission</th>
                <th>Mileage</th><th>FuelType</th><th>Tax</th><th>MPG</th><th>Engine Size</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataBmw as $b)
            <tr>
                <td>{{ $b->model }}</td>
                <td>{{ $b->year }}</td>
                <td>{{ $b->price }}</td>
                <td>{{ $b->transmission }}</td>
                <td>{{ $b->mileage }}</td>
                <td>{{ $b->fuelType }}</td>
                <td>{{ $b->tax }}</td>
                <td>{{ $b->mpg }}</td>
                <td>{{ $b->engineSize }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>