@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>جزئیات غذا</h1>

        <p><strong>نام:</strong> {{ $menu->name }}</p>
        <p><strong>قیمت:</strong> {{ $menu->price }} تومان</p>

        <a href="{{ route('menus.index') }}" class="btn btn-secondary">بازگشت</a>
    </div>
@endsection
