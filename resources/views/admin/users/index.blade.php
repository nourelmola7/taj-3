@extends('admin.layout')

@section('admin-title', 'إدارة المستخدمين')
@section('admin-actions')
<a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">➕ مستخدم جديد</a>
@endsection

@section('admin-content')
<div class="card">
    @if($users->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">👤</div>
            <p>لا يوجد مستخدمين</p>
        </div>
    @else
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم المستخدم</th>
                        <th>الدور</th>
                        <th>الحالة</th>
                        <th>المواقع</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td style="font-weight: 600;">{{ $user->username }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge badge-primary">مسؤول</span>
                            @else
                                <span class="badge badge-info">مدير موقع</span>
                            @endif
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="badge badge-success">نشط</span>
                            @else
                                <span class="badge badge-danger">غير نشط</span>
                            @endif
                        </td>
                        <td>
                            @foreach($user->sites as $site)
                                <span class="badge badge-info" style="margin: 2px;">{{ $site->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline btn-sm">✏️ تعديل</a>
                                <button type="button" class="btn btn-warning btn-sm" onclick="document.getElementById('pin-form-{{ $user->id }}').style.display = document.getElementById('pin-form-{{ $user->id }}').style.display === 'none' ? 'flex' : 'none'">🔑 تغيير PIN</button>
                            </div>
                            <form id="pin-form-{{ $user->id }}" action="{{ route('admin.users.resetPin', $user) }}" method="POST" style="display:none; gap: 8px; margin-top: 8px; align-items: center;">
                                @csrf
                                <input type="text" name="pin" class="form-control" placeholder="PIN جديد" maxlength="4" pattern="[0-9]{4}" style="width: 100px; padding: 8px 12px;" required>
                                <button type="submit" class="btn btn-success btn-sm">حفظ</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
