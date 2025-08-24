@extends('layouts.app')

@section('content')
    <div class="hero-section">
        <h1 class="hero-title">Welcome to Our Food & Fruit Shop</h1>
        <p class="hero-subtitle">Discover delicious meals and fresh fruits at unbeatable prices!</p>
    </div>

    <div class="container">
        <!-- Debug Info -->
        @if(config('app.debug'))
            <div class="debug-info">
                <p>Debug: Menus count = {{ $menus ? $menus->count() : 0 }}</p>
                <p>Debug: Popular menus count = {{ $menus ? $menus->where('is_popular', true)->count() : 0 }}</p>
                <p>Debug: Authenticated = {{ auth()->check() ? 'Yes' : 'No' }}</p>
            </div>
        @endif

        <!-- Popular Menus Section -->
        <h2 class="section-title">Most Popular Menus</h2>
        <div class="menu-grid">
            @if($menus && $menus->where('is_popular', true)->isNotEmpty())
                @foreach($menus->where('is_popular', true)->take(6) as $menu)
                    <div class="menu-card popular">
                        <span class="popular-badge">Popular</span>
                        <img src="{{ $menu->image_path ?: 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80&sig=' . $menu->id }}" alt="{{ $menu->name ?? 'Menu Item' }}" class="menu-image">
                        <div class="card-body">
                            <h2 class="menu-name">{{ $menu->name ?? 'Unnamed Menu' }}</h2>
                            <p class="menu-description">{{ $menu->description ?? 'Delicious and fresh!' }}</p>
                            <p class="menu-price">{{ number_format($menu->price ?? 0, 0, '.', ',') }} Toman</p>
                            @guest
                                <p class="login-notice">You should first login to our site and then order from our menu...</p>
                                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                            @else
                                <form method="POST" action="{{ route('orders.store') }}" class="order-form">
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                    <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                                    <button type="submit" class="btn btn-primary">Add to Cart</button>
                                </form>
                            @endguest
                        </div>
                    </div>
                @endforeach
            @else
                <p class="no-menus">No popular menus available at the moment.</p>
            @endif
        </div>

        <!-- All Menus Section -->
        <h2 class="section-title">Explore All Menus</h2>
        <div class="menu-grid">
            @if($menus && $menus->isNotEmpty())
                @foreach($menus as $menu)
                    <div class="menu-card">
                        <img src="{{ $menu->image_path ?: 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80&sig=' . $menu->id }}" alt="{{ $menu->name ?? 'Menu Item' }}" class="menu-image">
                        <div class="card-body">
                            <h2 class="menu-name">{{ $menu->name ?? 'Unnamed Menu' }}</h2>
                            <p class="menu-description">{{ $menu->description ?? 'Delicious and fresh!' }}</p>
                            <p class="menu-price">{{ number_format($menu->price ?? 0, 0, '.', ',') }} Toman</p>
                            @guest
                                <p class="login-notice">You should first login to our site and then order from our menu...</p>
                                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                            @else
                                <form method="POST" action="{{ route('orders.store') }}" class="order-form">
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                    <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                                    <button type="submit" class="btn btn-primary">Add to Cart</button>
                                </form>
                            @endguest
                        </div>
                    </div>
                @endforeach
            @else
                <p class="no-menus">No menus available at the moment.</p>
            @endif
        </div>
    </div>

    <style>
        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.3)), url('https://images.unsplash.com/photo-1513106580091-1d82408b8cd6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&h=400&q=80') center/cover no-repeat;
            padding: 4rem 1rem;
            text-align: center;
            animation: fadeIn 1.5s ease-in-out;
        }

        body.dark .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1513106580091-1d82408b8cd6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&h=400&q=80') center/cover no-repeat;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            margin-bottom: 1rem;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: #ddd;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Debug Info */
        .debug-info {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        body.dark .debug-info {
            background: #5a1c24;
            color: #f1b0b7;
        }

        /* Section Title */
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin: 2rem 0 1.5rem;
            background: linear-gradient(to right, #ff6b6b, #ff8e53);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        body.dark .section-title {
            color: #ddd;
            background: linear-gradient(to right, #d94f4f, #e07a3f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 2rem;
        }

        .menu-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeIn 0.8s ease-in-out backwards;
            position: relative;
        }

        body.dark .menu-card {
            background: #3a3a3a;
        }

        .menu-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        }

        .menu-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .menu-card:hover .menu-image {
            transform: scale(1.05);
        }

        /* Popular Badge */
        .popular-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: linear-gradient(to right, #ff6b6b, #ff8e53);
            color: white;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        body.dark .popular-badge {
            background: linear-gradient(to right, #d94f4f, #e07a3f);
        }

        .popular {
            border: 2px solid #ff8e53;
        }

        body.dark .popular {
            border-color: #e07a3f;
        }

        .card-body {
            padding: 15px;
        }

        .menu-name {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        body.dark .menu-name {
            color: #ddd;
        }

        .menu-description {
            color: #666;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        body.dark .menu-description {
            color: #aaa;
        }

        .menu-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #27ae60;
            margin-bottom: 15px;
        }

        body.dark .menu-price {
            color: #34d058;
        }

        .quantity-input {
            width: 60px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 8px;
            text-align: center;
            outline: none;
        }

        body.dark .quantity-input {
            border-color: #555;
            background: #2d2d2d;
            color: #ddd;
        }

        .quantity-input:focus {
            border-color: #ff8e53;
            box-shadow: 0 0 0 2px rgba(255, 142, 83, 0.3);
        }

        body.dark .quantity-input:focus {
            border-color: #e07a3f;
            box-shadow: 0 0 0 2px rgba(224, 122, 63, 0.3);
        }

        .menu-card form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-card button {
            flex: 1;
            background: linear-gradient(to right, #34d058, #28a745);
            color: white;
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        body.dark .menu-card button {
            background: linear-gradient(to right, #2cb44a, #1e7e34);
        }

        .menu-card button:hover {
            background: linear-gradient(to right, #28a745, #1e7e34);
        }

        body.dark .menu-card button:hover {
            background: linear-gradient(to right, #239b3b, #176b2a);
        }

        /* Login Notice */
        .login-notice {
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 10px;
            text-align: center;
        }

        body.dark .login-notice {
            color: #aaa;
        }

        /* No Menus Message */
        .no-menus {
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            margin: 2rem 0;
        }

        body.dark .no-menus {
            color: #aaa;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            .hero-subtitle {
                font-size: 1rem;
            }
            .section-title {
                font-size: 1.6rem;
            }
            .menu-card {
                margin: 0 auto;
            }
            .quantity-input {
                width: 50px;
            }
            .popular-badge {
                font-size: 0.8rem;
                padding: 4px 8px;
            }
            .login-notice {
                font-size: 0.9rem;
            }
        }
    </style>

    <script>
        // Parallax effect for hero section
        window.addEventListener('scroll', () => {
            const hero = document.querySelector('.hero-section');
            if (hero) {
                const scrollPosition = window.scrollY;
                hero.style.backgroundPositionY = `${scrollPosition * 0.5}px`;
            }
        });

        // Handle Add to Cart forms
        document.querySelectorAll('.order-form').forEach(form => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const button = form.querySelector('button');
                if (!button) return;

                button.textContent = 'Adding...';
                button.disabled = true;

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    if (response.ok) {
                        alert('✅ Item added to cart!');
                    } else {
                        const error = await response.json();
                        alert(`❌ Failed to add item: ${error.message || 'Please try again.'}`);
                    }
                } catch (err) {
                    console.error('Form submission error:', err);
                    alert('⚠️ An error occurred. Please try again.');
                } finally {
                    button.textContent = 'Add to Cart';
                    button.disabled = false;
                }
            });
        });

        // Card animation delay
        document.querySelectorAll('.menu-card').forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });

        // Fallback for images if loading fails
        document.querySelectorAll('.menu-image').forEach(img => {
            img.addEventListener('error', () => {
                img.src = 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80';
            });
        });
    </script>
@endsection
