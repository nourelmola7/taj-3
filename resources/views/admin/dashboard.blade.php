@extends('admin.layout')

@section('admin-title', 'لوحة التحكم')

@section('admin-content')
<div class="dashboard-grid">
    <div class="stat-card">
        <div class="stat-icon blue">🏗️</div>
        <div class="stat-info">
            <div class="stat-value">{{ $totalSites }}</div>
            <div class="stat-label">إجمالي المواقع</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">👤</div>
        <div class="stat-info">
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-label">المستخدمين</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon amber">📋</div>
        <div class="stat-info">
            <div class="stat-value">{{ $sitesWithWorkforce }} / {{ $totalSites }}</div>
            <div class="stat-label">مواقع سجلت عمالة اليوم</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">👷</div>
        <div class="stat-info">
            <div class="stat-value">{{ $totalWorkers + $totalCraftsmen }}</div>
            <div class="stat-label">إجمالي العمالة اليوم</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon blue">👷</div>
        <div class="stat-info">
            <div class="stat-value">{{ $totalWorkers }}</div>
            <div class="stat-label">عمال</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">🔨</div>
        <div class="stat-info">
            <div class="stat-value">{{ $totalCraftsmen }}</div>
            <div class="stat-label">حرفيين</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon red">📦</div>
        <div class="stat-info">
            <div class="stat-value">{{ $pendingTransfers }}</div>
            <div class="stat-label">تحويلات معلقة</div>
        </div>
    </div>
</div>
@endsection
