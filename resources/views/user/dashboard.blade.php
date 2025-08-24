@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="hero-title"> Welcome, {{ Auth::user()->name }}!</h1>
        <p class="intro-text">Explore our delicious menu items or check your orders.</p>
        <div class="button-group">
            <a href="{{ route('menus.index') }}" class="btn btn-primary">View Menu & Order</a>
            <a href="{{ route('orders.index') }}" class="btn btn-success">My Orders</a>
        </div>
    </div>

    <style>
        /* Hero Title */
        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #333;
            margin-bottom: 1rem;
            background: linear-gradient(to right, #ff6b6b, #ff8e53);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        .hero-title span {
            font-size: 2rem;
            margin-right: 0.5rem;
        }

        /* Intro Text */
        .intro-text {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 2rem;
            text-align: center;
            animation: fadeIn 1s ease-in-out 0.2s backwards;
        }

        /* Button Group */
        .button-group {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            animation: fadeIn 1.2s ease-in-out 0.4s backwards;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 600px) {
            .hero-title {
                font-size: 1.8rem;
            }
            .hero-title span {
                font-size: 1.5rem;
            }
            .intro-text {
                font-size: 1rem;
            }
            .button-group {
                flex-direction: column;
            }
            .button-group .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>

    <script>
        // Button hover and click animations
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('mouseenter', () => {
                button.style.transform = 'translateY(-2px)';
                button.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.2)';
            });
            button.addEventListener('mouseleave', () => {
                button.style.transform = 'translateY(0)';
                button.style.boxShadow = 'none';
            });
            button.addEventListener('click', () => {
                button.style.transform = 'translateY(0)';
                button.style.boxShadow = 'none';
                setTimeout(() => {
                    button.style.transform = 'translateY(-2px)';
                    button.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.2)';
                }, 200);
            });
        });
    </script>
@endsection
