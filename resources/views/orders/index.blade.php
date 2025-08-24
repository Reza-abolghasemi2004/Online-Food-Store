@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="hero-title">Orders</h1>
        <div class="card">
            <div class="card-body">
                <table class="orders-table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Menu</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->menu->name }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td class="status-{{ strtolower($order->status) }}">{{ $order->status }}</td>
                            <td>{{ number_format($order->total_price, 0, '.', ',') }} Toman</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        /* Table Styling */
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            animation: fadeIn 0.8s ease-in-out;
        }

        .orders-table th, .orders-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .orders-table th {
            background: linear-gradient(to right, #ff6b6b, #ff8e53);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .orders-table tr {
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .orders-table tr:hover {
            background: #f7f7f7;
            transform: translateY(-2px);
        }

        .orders-table td {
            color: #333;
            font-size: 0.95rem;
        }

        /* Status Styling */
        .status-pending {
            color: #f97316;
            font-weight: bold;
        }

        .status-confirmed {
            color: #28a745;
            font-weight: bold;
        }

        .status-cancelled {
            color: #ef4444;
            font-weight: bold;
        }

        /* Hero Title */
        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #333;
            margin-bottom: 1.5rem;
            background: linear-gradient(to right, #ff6b6b, #ff8e53);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 1.8rem;
            }

            .orders-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            .orders-table th, .orders-table td {
                padding: 0.75rem;
                font-size: 0.85rem;
            }
        }
    </style>

    <script>
        // Table row animation on load
        document.querySelectorAll('.orders-table tbody tr').forEach((row, index) => {
            row.style.animationDelay = `${index * 0.1}s`;
            row.classList.add('fade-in');
        });

        // Add fade-in class for animation
        const style = document.createElement('style');
        style.innerHTML = `
            .fade-in {
                animation: fadeIn 0.5s ease-in-out backwards;
            }
        `;
        document.head.appendChild(style);
    </script>
@endsection
