@extends('layouts.app')

@section('title', $site->name . ' - لوحة الموقع')

@section('content')
<div class="page-header">
    <h1>
        <span class="header-icon">📊</span>
        {{ $site->name }}
    </h1>
    <span style="color: var(--text-muted); font-size: 0.85rem;">{{ now()->format('Y/m/d') }} - {{ now()->translatedFormat('l') }}</span>
</div>

<!-- Stats Cards -->
<div class="dashboard-grid">
    <div class="stat-card">
        <div class="stat-icon blue">👷</div>
        <div class="stat-info">
            <div class="stat-value">{{ $workforce ? $workforce->workers_count : 0 }}</div>
            <div class="stat-label">عمال اليوم</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">🔨</div>
        <div class="stat-info">
            <div class="stat-value">{{ $workforce ? $workforce->craftsmen_count : 0 }}</div>
            <div class="stat-label">حرفيين اليوم</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon amber">🔧</div>
        <div class="stat-info">
            <div class="stat-value">{{ $toolsCount }}</div>
            <div class="stat-label">إجمالي المعدات</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">📦</div>
        <div class="stat-info">
            <div class="stat-value">{{ $pendingIncoming }}</div>
            <div class="stat-label">تحويلات واردة</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h2>
            <span class="card-title-icon">⚡</span>
            الإجراءات السريعة
        </h2>
    </div>

    <div class="quick-actions">
        <a href="{{ route('workforce.index') }}" class="action-card">
            <div class="action-icon">👷</div>
            <span class="action-label">تسجيل العمالة</span>
            @if(!$workforce)
                <span class="action-badge">!</span>
            @endif
        </a>

        <a href="{{ route('tools.index') }}" class="action-card green">
            <div class="action-icon">🔧</div>
            <span class="action-label">المعدات</span>
        </a>

        <a href="{{ route('transfers.index') }}" class="action-card amber">
            <div class="action-icon">🔄</div>
            <span class="action-label">التحويلات</span>
            @if($pendingIncoming > 0)
                <span class="action-badge">{{ $pendingIncoming }}</span>
            @endif
        </a>

        <a href="{{ route('transfers.create') }}" class="action-card purple">
            <div class="action-icon">📤</div>
            <span class="action-label">إرسال تحويل</span>
        </a>
    </div>
</div>
@endsection
