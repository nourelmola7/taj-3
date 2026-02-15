@extends('layouts.app')

@section('title', '403 - غير مصرح')

@section('content')
<div class="login-wrapper">
    <div class="login-card" style="text-align: center;">
        <div style="font-size: 4rem; margin-bottom: 16px;">🚫</div>
        <h1 style="margin-bottom: 8px;">غير مصرح</h1>
        <p style="color: var(--text-muted); margin-bottom: 24px;">لا يمكنك الوصول لهذه الصفحة</p>
        <a href="{{ url('/') }}" class="btn btn-primary">العودة للرئيسية</a>
    </div>
</div>
@endsection
