@extends('admin.layout')

@section('admin-title', 'تعديل المستخدم: ' . $user->username)
@section('admin-actions')
<a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">← رجوع</a>
@endsection

@section('admin-content')
<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>اسم المستخدم</label>
            <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
        </div>

        <div class="form-group">
            <label>الدور</label>
            <select name="role" class="form-control" required>
                <option value="site_manager" {{ old('role', $user->role) === 'site_manager' ? 'selected' : '' }}>مدير موقع</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>مسؤول</option>
            </select>
        </div>

        <div class="form-group">
            <label class="checkbox-group">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                <span>الحساب نشط</span>
            </label>
        </div>

        <div class="form-group">
            <label>المواقع المتاحة</label>
            <div class="sites-checklist">
                @foreach($sites as $site)
                <label>
                    <input type="checkbox" name="sites[]" value="{{ $site->id }}" {{ in_array($site->id, old('sites', $userSites)) ? 'checked' : '' }}>
                    <span>{{ $site->name }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block">💾 حفظ التعديلات</button>
    </form>
</div>
@endsection
