@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1>
        <img src="{{ asset('images/logo.jpg') }}" alt="تاج العمارة" class="logo-image logo-navbar" style="width:44px;height:44px;">
        @yield('admin-title', 'لوحة التحكم')
    </h1>
    @yield('admin-actions')
</div>

<nav class="admin-nav">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 الرئيسية</a>
    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">👤 المستخدمين</a>
    <a href="{{ route('admin.sites.index') }}" class="{{ request()->routeIs('admin.sites.*') ? 'active' : '' }}">🏗️ المواقع</a>
    <a href="{{ route('admin.tools.index') }}" class="{{ request()->routeIs('admin.tools.*') ? 'active' : '' }}">🔧 الأدوات</a>
    <a href="{{ route('admin.inventory.index') }}" class="{{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">📦 المخزون</a>
    <a href="{{ route('admin.reports.workforce') }}" class="{{ request()->routeIs('admin.reports.workforce') ? 'active' : '' }}">📋 تقارير العمالة</a>
    <a href="{{ route('admin.reports.transfers') }}" class="{{ request()->routeIs('admin.reports.transfers') ? 'active' : '' }}">🔄 تقارير التحويلات</a>
</nav>

@yield('admin-content')
@endsection