@extends('layouts.app')

@section('title', 'معدات الموقع')

@section('content')
<div class="page-header">
    <h1>
        <span class="header-icon">🔧</span>
        معدات الموقع
    </h1>
    <a href="{{ route('dashboard') }}" class="btn btn-outline btn-sm">← رجوع</a>
</div>

<div class="card">
    @if($siteTools->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🔧</div>
            <p>لا توجد معدات مسجلة في هذا الموقع</p>
        </div>
    @else
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الأداة</th>
                        <th>الكمية</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siteTools as $index => $st)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="font-weight: 600;">{{ $st->tool->name }}</td>
                        <td>
                            <span style="font-size: 1.2rem; font-weight: 700; color: var(--accent-blue);">{{ $st->quantity }}</span>
                        </td>
                        <td>
                            <span class="badge badge-success">متوفر</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
