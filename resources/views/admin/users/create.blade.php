@extends('admin.layout')

@section('admin-title', 'إضافة مستخدم جديد')
@section('admin-actions')
<a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">← رجوع</a>
@endsection

@section('admin-content')
<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>اسم المستخدم</label>
            <input type="text" name="username" class="form-control" value="{{ old('username') }}" required placeholder="أدخل اسم المستخدم">
        </div>

        <div class="form-group">
            <label>رمز الدخول (4 أرقام)</label>
            <input type="text" name="pin" class="form-control" maxlength="4" pattern="[0-9]{4}" required placeholder="0000" style="direction: ltr; text-align: center; letter-spacing: 8px; font-size: 1.2rem;">
        </div>

        <div class="form-group">
            <label>الدور</label>
            <select name="role" class="form-control" required>
                <option value="site_manager" {{ old('role') === 'site_manager' ? 'selected' : '' }}>مدير موقع</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>مسؤول</option>
            </select>
        </div>

        <div class="form-group">
            <label>المواقع المتاحة</label>
            <div class="sites-checklist">
                @foreach($sites as $site)
                <label>
                    <input type="checkbox" name="sites[]" value="{{ $site->id }}" {{ in_array($site->id, old('sites', [])) ? 'checked' : '' }}>
                    <span>{{ $site->name }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block">💾 إنشاء المستخدم</button>
    </form>
</div>
@endsection
