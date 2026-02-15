@extends('admin.layout')

@section('admin-title', 'إدارة المواقع')
@section('admin-actions')
<a href="{{ route('admin.sites.create') }}" class="btn btn-primary btn-sm">➕ موقع جديد</a>
@endsection

@section('admin-content')
<div class="card">
    @if($sites->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🏗️</div>
            <p>لا توجد مواقع</p>
        </div>
    @else
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الموقع</th>
                        <th>عدد المستخدمين</th>
                        <th>تاريخ الإنشاء</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sites as $site)
                    <tr>
                        <td>{{ $site->id }}</td>
                        <td style="font-weight: 600;">{{ $site->name }}</td>
                        <td>{{ $site->users_count }}</td>
                        <td>{{ $site->created_at->format('Y/m/d') }}</td>
                        <td>
                            <div style="display: flex; gap: 6px;">
                                <a href="{{ route('admin.sites.edit', $site) }}" class="btn btn-outline btn-sm">✏️ تعديل</a>
                                <form action="{{ route('admin.sites.destroy', $site) }}" method="POST" data-confirm-submit="⚠️ تحذير: سيتم حذف الموقع '{{ $site->name }}' نهائياً مع جميع البيانات المرتبطة (سجلات العمالة، التحويلات، المخزون، تعيينات المستخدمين). هل أنت متأكد؟">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️ حذف نهائي</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
