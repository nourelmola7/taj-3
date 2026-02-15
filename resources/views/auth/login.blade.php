@extends('layouts.app')

@section('title', 'تسجيل الدخول - نظام إدارة مواقع تاج العمارة')

@section('content')
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-logo">
            <img src="{{ asset('images/logo.jpg') }}" alt="تاج العمارة للمقاولات" class="logo-image logo-login">
            <h1 class="brand-title">نظام إدارة مواقع تاج العمارة</h1>
            <p class="brand-subtitle">إدارة العمالة والمعدات</p>
        </div>

        <form action="{{ route('login.submit') }}" method="POST" id="login-form">
            @csrf

            <div class="form-group">
                <label>اسم المستخدم</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="أدخل اسم المستخدم"
                       value="{{ old('username') }}"
                       required
                       autocomplete="username"
                       autofocus>
            </div>

            <div class="form-group">
                <label>رمز الدخول (4 أرقام)</label>
                <div class="pin-input-group">
                    <input type="password" class="pin-input" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                    <input type="password" class="pin-input" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                    <input type="password" class="pin-input" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                    <input type="password" class="pin-input" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                </div>
                <input type="hidden" name="pin" id="pin-hidden">
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top: 24px;">
                تسجيل الدخول
            </button>
        </form>
    </div>
</div>
@endsection