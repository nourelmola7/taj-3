@extends('admin.layout')

@section('admin-title', 'تعديل الموقع: ' . $site->name)
@section('admin-actions')
<a href="{{ route('admin.sites.index') }}" class="btn btn-outline btn-sm">← رجوع</a>
@endsection

@section('admin-content')
<div class="card" style="max-width: 500px;">
    <form action="{{ route('admin.sites.update', $site) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>اسم الموقع</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $site->name) }}" required>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block">💾 حفظ التعديلات</button>
    </form>
</div>
@endsection
