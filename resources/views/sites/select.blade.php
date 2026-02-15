@extends('layouts.app')

@section('title', 'اختيار الموقع')

@section('content')
<div class="page-header">
    <h1>
        <span class="header-icon">📍</span>
        اختر الموقع
    </h1>
</div>

@if($sites->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">🏗️</div>
        <p>لا توجد مواقع متاحة لك حالياً</p>
        <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 8px;">تواصل مع المسؤول لتعيين مواقع لحسابك</p>
    </div>
@else
    <div class="sites-grid">
        @foreach($sites as $site)
        <form action="{{ route('sites.choose', $site) }}" method="POST">
            @csrf
            <button type="submit" class="site-card" style="width: 100%; border: 1px solid var(--border-color);">
                <div class="site-icon">🏗️</div>
                <div class="site-name">{{ $site->name }}</div>
                @if($site->hasWorkforceToday)
                    <div class="site-status registered">
                        ✅ تم تسجيل العمالة اليوم
                    </div>
                @else
                    <div class="site-status not-registered">
                        ⏳ لم يتم التسجيل
                    </div>
                @endif
            </button>
        </form>
        @endforeach
    </div>
@endif
@endsection
