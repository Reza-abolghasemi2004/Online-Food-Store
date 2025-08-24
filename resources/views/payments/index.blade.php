@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>سفارش‌های در انتظار پرداخت</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-striped">
            <thead>
            <tr>
                <th>شماره سفارش</th>
                <th>مبلغ قابل پرداخت</th>
                <th>عملیات</th>
            </tr>
            </thead>
            <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ number_format($order->total_payable) }} تومان</td>
                    <td>
                        <form method="POST" action="{{ route('payments.pay', $order->id) }}">
                            @csrf
                            <button class="btn btn-success">پرداخت</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
