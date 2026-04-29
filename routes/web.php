<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $customers = Http::get('http://127.0.0.1:8001/api/customers')->json();
    $vehicles = Http::get('http://127.0.0.1:8002/api/vehicles')->json();
    $bookings = Http::get('http://127.0.0.1:8003/api/bookings')->json();

    return view('dashboard', [
        'customers' => $customers,
        'vehicles' => $vehicles,
        'bookings' => $bookings,
    ]);
});

Route::post('/customers', function (Request $request) {
    Http::post('http://127.0.0.1:8001/api/customers', [
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
    ]);

    return redirect('/');
});

Route::post('/vehicles', function (Request $request) {
    Http::post('http://127.0.0.1:8002/api/vehicles', [
        'brand' => $request->brand,
        'model' => $request->model,
        'year' => $request->year,
        'price' => $request->price,
    ]);

    return redirect('/');
});

Route::post('/bookings', function (Request $request) {
    Http::post('http://127.0.0.1:8003/api/bookings', [
        'customer_id' => $request->customer_id,
        'vehicle_id' => $request->vehicle_id,
        'booking_date' => $request->booking_date,
        'type' => $request->type,
    ]);

    return redirect('/');
});

Route::post('/payments', function (Request $request) {
    Http::post('http://127.0.0.1:8004/api/payments/' . $request->booking_id, [
        'amount' => $request->amount,
        'payment_method' => $request->payment_method,
    ]);

    return redirect('/');
});