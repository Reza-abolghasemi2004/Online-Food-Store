@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>ویرایش غذا</h1>

        <form action="{{ route('menus.update', $menu) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>نام غذا</label>
                <input type="text" name="name" class="form-control" value="{{ $menu->name }}" required>
            </div>

            <div class="mb-3">
                <label>قیمت</label>
                <input type="number" name="price" class="form-control" value="{{ $menu->price }}" required>
            </div>

            <button class="btn btn-primary">ذخیره تغییرات</button>
        </form>
    </div>
@endsection
