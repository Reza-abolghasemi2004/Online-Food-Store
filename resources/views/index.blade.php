@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>لیست غذاها</h1>
        <a href="{{ route('menus.create') }}" class="btn btn-primary">+ افزودن غذا</a>

        @if(session('success'))
            <div class="alert alert-success mt-2">{{ session('success') }}</div>
        @endif

        <table class="table mt-3">
            <thead>
            <tr>
                <th>نام غذا</th>
                <th>قیمت</th>
                <th>عملیات</th>
            </tr>
            </thead>
            <tbody>
            @foreach($menus as $menu)
                <tr>
                    <td>{{ $menu->name }}</td>
                    <td>{{ $menu->price }} تومان</td>
                    <td>
                        <a href="{{ route('menus.show', $menu) }}" class="btn btn-info btn-sm">نمایش</a>
                        <a href="{{ route('menus.edit', $menu) }}" class="btn btn-warning btn-sm">ویرایش</a>
                        <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('مطمئنی؟')">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
