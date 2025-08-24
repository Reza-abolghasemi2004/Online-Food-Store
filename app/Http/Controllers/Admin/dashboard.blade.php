@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>📊 داشبورد ادمین</h1>
        <ul>
            <li><a href="{{ route('menus.index') }}">مدیریت منو</a></li>
            <li><a href="{{ url('/admin/reports') }}">گزارش‌ها</a></li>
            <li><a href="{{ route('discounts.index') }}">تخفیف‌ها</a></li>
            <li><a href="#">مدیریت کامنت‌ها</a></li>
        </ul>
    </div>
@endsection
