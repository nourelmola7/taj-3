@extends('layouts.app')

@section('title', 'تسجيل العمالة اليومية')

@section('content')
<div class="page-header">
    <h1>
        <span class="header-icon">👷</span>
        تسجيل العمالة اليومية
    </h1>
    <a href="{{ route('dashboard') }}" class="btn btn-outline btn-sm">← رجوع</a>
</div>

<div class="card">
    <div class="card-header">
        <h2>
            📅 {{ now()->format('Y/m/d') }}
        </h2>
        @if($workforce)
            <span class="badge badge-success">✅ مسجل</span>
        @else
            <span class="badge badge-warning">⏳ لم يتم التسجيل</span>
        @endif
    </div>

    <form action="{{ route('workforce.store') }}" method="POST">
        @csrf

        <div class="form-row" style="margin-bottom: 24px;">
            <div class="counter-group">
                <label>👷 عدد العمال</label>
                <div class="counter-controls">
                    <button type="button" class="counter-btn plus" data-target="workers_count">+</button>
                    <input type="number"
                           id="workers_count"
                           name="workers_count"
                           class="counter-value"
                           value="{{ $workforce ? $workforce->workers_count : 0 }}"
                           min="0"
                           max="9999">
                    <button type="button" class="counter-btn minus" data-target="workers_count">−</button>
                </div>
            </div>

            <div class="counter-group">
                <label>🔨 عدد الحرفيين</label>
                <div class="counter-controls">
                    <button type="button" class="counter-btn plus" data-target="craftsmen_count">+</button>
                    <input type="number"
                           id="craftsmen_count"
                           name="craftsmen_count"
                           class="counter-value"
                           value="{{ $workforce ? $workforce->craftsmen_count : 0 }}"
                           min="0"
                           max="9999">
                    <button type="button" class="counter-btn minus" data-target="craftsmen_count">−</button>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block">
            {{ $workforce ? '📝 تحديث البيانات' : '💾 حفظ البيانات' }}
        </button>
    </form>
</div>
@endsection
