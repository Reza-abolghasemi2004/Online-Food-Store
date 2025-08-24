@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>🔥 غذاهای پرطرفدار</h2>

        <table class="table table-striped">
            <thead>
            <tr>
                <th>نام غذا</th>
                <th>تعداد فروش</th>
            </tr>
            </thead>
            <tbody>
            @foreach($topMenus as $row)
                <tr>
                    <td>{{ $row->name }}</td>
                    <td>{{ $row->total_sold }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
