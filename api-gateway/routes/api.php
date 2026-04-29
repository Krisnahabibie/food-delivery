<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

// Proxy ke User Service
Route::any('users/{path?}', function (Request $req, $path = '') {
    $url = 'http://localhost:8001/api/users/' . $path;
    $response = Http::withHeaders($req->headers->all())
        ->{strtolower($req->method())}($url, $req->all());
    return response($response->body(), $response->status())
        ->header('Content-Type', 'application/json');
})->where('path', '.*');

// Proxy ke Restaurant Service
Route::any('restaurants/{path?}', function (Request $req, $path = '') {
    $url = 'http://localhost:8002/api/restaurants/' . $path;
    $response = Http::{strtolower($req->method())}($url, $req->all());
    return response($response->body(), $response->status());
})->where('path', '.*');

// Proxy ke Order Service
Route::any('orders/{path?}', function (Request $req, $path = '') {
    $url = 'http://localhost:8003/api/orders/' . $path;
    $response = Http::{strtolower($req->method())}($url, $req->all());
    return response($response->body(), $response->status());
})->where('path', '.*');