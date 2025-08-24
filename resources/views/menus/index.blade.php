@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="hero-title">Menu List</h1>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="grid">
            @foreach($menus as $menu)
                <div class="card">
                    <div class="card-body">
                        <h3 class="menu-name">{{ $menu->name }}</h3>
                        <p class="menu-price">{{ number_format($menu->price, 0, '.', ',') }} Toman</p>
                        <a href="{{ route('menus.show', $menu->id) }}" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="action-buttons">
            <a href="{{ route('user.dashboard') }}" class="btn btn-success">Back to Dashboard</a>
        </div>
    </div>

    <style>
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

        /* Menu Card */
        .menu-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .menu-price {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 1rem;
        }

        /* Action Buttons */
        .action-buttons {
            margin-top: 2rem;
            text-align: center;
        }

        /* Success Alert */
        .alert-success {
            background: linear-gradient(to right, #34d058, #28a745);
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            text-align: center;
            animation: slideIn 0.5s ease-in-out;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 1.8rem;
            }
            .menu-name {
                font-size: 1.3rem;
            }
            .menu-price {
                font-size: 1rem;
            }
            .action-buttons .btn {
                width: 100%;
            }
        }
    </style>

    <script>
        // Card animation on load
        document.querySelectorAll('.card').forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('fade-in');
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
