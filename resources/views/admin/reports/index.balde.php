@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Reports</h1>
    <ul>
        <li><a href="{{ url('/admin/reports/orders') }}">Orders by Status</a></li>
        <li><a href="{{ url('/admin/reports/top-menus') }}">Top Menus</a></li>
        <li><a href="{{ url('/admin/reports/payments') }}">Payments Summary</a></li>
    </ul>
</div>
@endsection
