<!DOCTYPE html>
<html>
<head>
    <title>Sistem Showroom Mobil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f4f4;
        }

        h1 {
            color: #222;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        input, select, button {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 12px;
        }

        button {
            background: #b00020;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        th {
            background: #222;
            color: white;
        }

        .full {
            grid-column: span 2;
        }
    </style>
</head>
<body>

<h1>Sistem Showroom Mobil</h1>

<div class="container">

    <div class="card">
        <h2>Tambah Customer</h2>
        <form method="POST" action="/customers">
            @csrf
            <input type="text" name="name" placeholder="Nama customer" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="No HP" required>
            <button type="submit">Simpan Customer</button>
        </form>
    </div>

    <div class="card">
        <h2>Tambah Mobil</h2>
        <form method="POST" action="/vehicles">
            @csrf
            <input type="text" name="brand" placeholder="Brand" required>
            <input type="text" name="model" placeholder="Model" required>
            <input type="number" name="year" placeholder="Tahun" required>
            <input type="number" name="price" placeholder="Harga" required>
            <button type="submit">Simpan Mobil</button>
        </form>
    </div>

    <div class="card">
        <h2>Buat Booking</h2>
        <form method="POST" action="/bookings">
            @csrf
            <input type="number" name="customer_id" placeholder="Customer ID" required>
            <input type="number" name="vehicle_id" placeholder="Vehicle ID" required>
            <input type="date" name="booking_date" required>
            <select name="type" required>
                <option value="test_drive">Test Drive</option>
                <option value="booking_unit">Booking Unit</option>
            </select>
            <button type="submit">Buat Booking</button>
        </form>
    </div>

    <div class="card">
        <h2>Payment</h2>
        <form method="POST" action="/payments">
            @csrf
            <input type="number" name="booking_id" placeholder="Booking ID" required>
            <input type="number" name="amount" placeholder="Nominal Pembayaran" required>
            <select name="payment_method" required>
                <option value="transfer">Transfer</option>
                <option value="cash">Cash</option>
            </select>
            <button type="submit">Bayar</button>
        </form>
    </div>

    <div class="card full">
        <h2>Data Mobil</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Tahun</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>

            @foreach(($vehicles['data'] ?? $vehicles ?? []) as $vehicle)
                <tr>
                    <td>{{ $vehicle['id'] ?? '-' }}</td>
                    <td>{{ $vehicle['brand'] ?? '-' }}</td>
                    <td>{{ $vehicle['model'] ?? '-' }}</td>
                    <td>{{ $vehicle['year'] ?? '-' }}</td>
                    <td>{{ $vehicle['price'] ?? '-' }}</td>
                    <td>{{ $vehicle['status'] ?? '-' }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    <div class="card full">
        <h2>Data Booking</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Customer ID</th>
                <th>Vehicle ID</th>
                <th>Tanggal</th>
                <th>Type</th>
                <th>Status</th>
            </tr>

            @foreach(($bookings['data'] ?? $bookings ?? []) as $booking)
                <tr>
                    <td>{{ $booking['id'] ?? '-' }}</td>
                    <td>{{ $booking['customer_id'] ?? '-' }}</td>
                    <td>{{ $booking['vehicle_id'] ?? '-' }}</td>
                    <td>{{ $booking['booking_date'] ?? '-' }}</td>
                    <td>{{ $booking['type'] ?? '-' }}</td>
                    <td>{{ $booking['status'] ?? '-' }}</td>
                </tr>
            @endforeach
        </table>
    </div>

</div>

</body>
</html>