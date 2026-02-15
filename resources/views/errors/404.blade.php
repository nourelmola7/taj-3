@extends('layouts.app')

@section('title', '404 - الصفحة غير موجودة')

@section('content')
<div class="login-wrapper">
    <div class="login-card" style="text-align: center;">
        <div style="font-size: 4rem; margin-bottom: 16px;">🔍</div>
        <h1 style="margin-bottom: 8px;">الصفحة غير موجودة</h1>
        <p style="color: var(--text-muted); margin-bottom: 24px;">الصفحة التي تبحث عنها غير موجودة</p>
        <a href="{{ url('/') }}" class="btn btn-primary">العودة للرئيسية</a>
    </div>
</div>
@endsection
