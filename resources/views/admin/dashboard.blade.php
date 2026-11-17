@extends('layouts.admin')
@section('title', 'Dashboard | Webtoko')
@section('content')

@include('components.topbar', [
'title' => 'Dashboard Administrasi',
'subtitle' => 'Selamat pagi, Admin Webtoko'
])
<div class="dashboard">
    <div class="container">
        <a href="{{ route('admin.merchants') }}"><button class="btn-default">Daftar Mitra</button></a>
        <a href=""><button class="btn-default">Daftar Toko</button></a>
    </div>
    <!-- KPI Cards -->
    <div class="container">
        <div class="stat-card">
            <h2>{{ $merchants->count() }}</h2>
            <p>Mitra Terdaftar</p>
        </div>
        <div class="stat-card">
            <h2>{{ $stalls->count() }}</h2>
            <p>Toko Terdaftar</p>
        </div>
        <div class="stat-card">
            <h2>{{ $merchants->where('status', 'pending')->count() }}</h2>
            <p>Mitra Baru Menunggu Konfirmasi</p>
        </div>
        <div class="stat-card">
            <h2>{{ $stalls->where('status', 'pending')->count() }}</h2>
            <p>Toko Baru Menunggu Konfirmasi</p>
        </div>
    </div>

    <div class="container">
        <!-- Activity List -->
        <section class="panel activity-panel">
            <a href="{{ route('merchant.transactions') }}"><h3>Histori Aktivitas</h3></a>
            <ul class="activity-list">
                <li>New user registered</li>
                <li>Invoice #102 paid</li>
                <li>Monthly report generated</li>
                <li>Admin updated settings</li>
                <li>System backup completed</li>
            </ul>
        </section>
        <section class="panel map-panel">
            <h3>Lokasi Semua Toko yang Terdaftar</h3>
            <div class="map-placeholder">
                MAP PLACEHOLDER
            </div>
        </section>
    </div>
</div>