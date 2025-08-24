@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>📊 گزارش سفارش‌ها بر اساس وضعیت</h2>

        <table class="table table-bordered">
            <thead>
            <tr>
                <th>وضعیت</th>
                <th>تعداد سفارش</th>
            </tr>
            </thead>
            <tbody>
            @foreach($report as $row)
                <tr>
                    <td>{{ $row->status }}</td>
                    <td>{{ $row->total }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
