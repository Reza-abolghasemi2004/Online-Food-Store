@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>💰 جمع‌بندی پرداخت‌ها</h2>

        <div class="card">
            <div class="card-body">
                <p><strong>کل درآمد:</strong> {{ number_format($report->total_income,0) }} تومان</p>
                <p><strong>تعداد سفارش‌های پرداخت شده:</strong> {{ $report->total_orders }}</p>
            </div>
        </div>
    </div>
@endsection
