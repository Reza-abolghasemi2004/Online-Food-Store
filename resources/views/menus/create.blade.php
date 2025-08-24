@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>افزودن غذای جدید</h1>

        <form action="{{ route('menus.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>نام غذا</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>قیمت</label>
                <input type="number" name="price" class="form-control" required>
            </div>

            <button class="btn btn-success">ذخیره</button>
        </form>
    </div>
@endsection
