@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>ثبت سفارش</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ url('/orders') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>انتخاب غذا:</label>
                <select name="menu_id" class="form-control" required>
                    @foreach($menus as $menu)
                        <option value="{{ $menu->id }}">{{ $menu->name }} ({{ $menu->price }} تومان)</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>تعداد:</label>
                <input type="number" name="quantity" value="1" min="1" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">ثبت سفارش</button>
        </form>
    </div>
@endsection
