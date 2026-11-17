@extends('layouts.merchant')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/topbar.css') }}">
@endsection
@section('title', 'Dashboard | Webtoko')
@section('content')

@if ($merchant->stall == [])
<div class="panel">
    <h1>Kamu belum mendaftarkan tokomu!</h1>
    <a href="{{ route('merchant.stall.create') }}"><button class="btn-default">Daftarkan Toko Baru</button></a>
    <form action="{{ route('logout') }}" method="POST">
        <button type="submit" class="btn-danger">Logout</button>
    </form>
</div>
@else
<x-topbar title="Dashboard {{ $merchant->stall->name }}" subtitle="Selamat Pagi, {{ $merchant->name }}"/>
<div class="dashboard">
    <div class="container">
        <a href="{{ route('merchant.products') }}"><button class="btn-default">Daftar Produk</button></a>
        <a href="{{ route('merchant.transactions') }}"><button class="btn-default">Histori Transaksi</button></a>
        <a href="{{ route('merchant.cashier') }}"><button class="btn-default">Mode Kasir</button></a>
    </div>
    <!-- KPI Cards -->
    <div class="container">
        <x-statcard data="Rp{{ $dailyTransactions->sum('total') }}" text="Pemasukan Hari Ini"/>
        <x-statcard data="{{ $dailyTransactions->count() }}" text="Penjualan Hari Ini"/>
        <x-statcard data="Rp{{ $weeklyTransactions->sum('total') }}" text="Pemasukan Minggu Ini"/>
        <x-statcard data="{{ $weeklyTransactions->count() }}" text="Penjualan Minggu Ini"/>
    </div>

    <div class="container">
        <section class="panel">
            <h3>Produk yang Terjual, Mingguan</h3>
            <div class="chart-panel">
                <canvas id="productChart"></canvas>
            </div>
        </section>
        <section class="panel">
            <h3>Pendapatan Penjualan Minggu Ini</h3>
            <div class="chart-panel">
                <canvas id="revenueChart"></canvas>
            </div>
        </section>
    </div>

    <div class="container">
        <section class="panel activity-panel">
            <h3>Histori Transaksi</h3>
            <ul class="activity-list">
                @foreach ($dailyTransactions->sortByDesc('updated_at')->take(5) as $t)
                <li>{{ $t->updated_at }} | Rp{{ $t->total }}</li>
                @endforeach
            </ul>
        </section>
        <section class="panel map-panel">
            <h3>Lokasi Tokomu</h3>
            <div class="map-placeholder">
                MAP PLACEHOLDER
            </div>
        </section>
    </div>
</div>
<script>
    const ctxproduct = document.getElementById('productChart');
    new Chart(ctxproduct, {
        type: 'doughnut',
        data: {
            labels: @json($productChartData['labels'] ?? []),
            datasets: [{
                label: 'Terjual',
                data: @json($productChartData['data'] ?? []),
                borderWidth: 2,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
    
    const ctxrevenue = document.getElementById('revenueChart');
    new Chart(ctxrevenue, {
        type: 'bar',
        data: {
            labels: @json($revenueChartData['labels'] ?? []),
            datasets: [{
                label: 'Terjual',
                data: @json($revenueChartData['data'] ?? []),
                borderWidth: 2,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y'
        }
    });
</script>
@endif