<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Food & Fruit Shop') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background 0.3s ease, color 0.3s ease;
        }

        body.light {
            background: linear-gradient(to bottom, #f7f7f7, #e0e0e0);
            color: #333;
        }

        body.dark {
            background: linear-gradient(to bottom, #2d2d2d, #1a1a1a);
            color: #ddd;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(to right, #ff6b6b, #ff8e53);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            padding: 0.75rem 1rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        body.dark .navbar {
            background: linear-gradient(to right, #d94f4f, #e07a3f);
        }

        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .navbar-brand span {
            font-size: 1.5rem;
        }

        .navbar-links {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 0.5rem;
            align-items: center;
        }

        .navbar-links li {
            position: relative;
        }

        .navbar-links a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .navbar-links a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            padding: 0.5rem;
            top: 100%;
            right: 0;
            min-width: 150px;
            z-index: 1001;
        }

        body.dark .dropdown-menu {
            background: #3a3a3a;
            border-color: #555;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
            animation: slideIn 0.3s ease-in-out;
        }

        .dropdown-menu a {
            color: #333;
            display: block;
            padding: 0.5rem 1rem;
            border-radius: 4px;
        }

        body.dark .dropdown-menu a {
            color: #ddd;
        }

        .dropdown-menu a:hover {
            background: #f7f7f7;
            color: #ff8e53;
        }

        body.dark .dropdown-menu a:hover {
            background: #4a4a4a;
            color: #ff9e6d;
        }

        /* Theme Toggle Button */
        .theme-toggle {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            padding: 0.5rem;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .theme-toggle:hover {
            transform: scale(1.1);
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 2rem 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Card (for reusability) */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        body.dark .card {
            background: #3a3a3a;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Buttons (for reusability) */
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            color: white;
            text-decoration: none;
            transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(to right, #ff6b6b, #ff8e53);
        }

        body.dark .btn-primary {
            background: linear-gradient(to right, #d94f4f, #e07a3f);
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #ef4444, #f97316);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        body.dark .btn-primary:hover {
            background: linear-gradient(to right, #c03939, #d96a2f);
        }

        .btn-success {
            background: linear-gradient(to right, #34d058, #28a745);
        }

        body.dark .btn-success {
            background: linear-gradient(to right, #2cb44a, #1e7e34);
        }

        .btn-success:hover {
            background: linear-gradient(to right, #28a745, #1e7e34);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        body.dark .btn-success:hover {
            background: linear-gradient(to right, #239b3b, #176b2a);
        }

        /* Grid (for reusability) */
        .grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Background Animation */
        body.light::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255, 107, 107, 0.1), rgba(255, 142, 83, 0.1));
            animation: gradientShift 10s ease infinite;
            z-index: -1;
        }

        body.dark::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(45, 45, 45, 0.1), rgba(26, 26, 26, 0.1));
            animation: gradientShift 10s ease infinite;
            z-index: -1;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Modern Footer */
        footer {
            background: linear-gradient(to right, #ff6b6b, #ff8e53);
            color: white;
            padding: 3rem 1rem;
            text-align: center;
            box-shadow: 0 -4px 8px rgba(0, 0, 0, 0.15);
            margin-top: auto;
        }

        body.dark footer {
            background: linear-gradient(to right, #d94f4f, #e07a3f);
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            padding: 0 1rem;
        }

        .footer-section {
            text-align: left;
        }

        .footer-section h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #fff;
            position: relative;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: -0.3rem;
            left: 0;
            width: 50px;
            height: 3px;
            background: #ffd700;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section li {
            margin-bottom: 0.75rem;
        }

        .footer-section a {
            color: #fff;
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s ease, transform 0.2s ease;
        }

        .footer-section a:hover {
            color: #ffd700;
            transform: translateX(5px);
        }

        .social-icons {
            display: flex;
            gap: 1.5rem;
            justify-content: flex-start;
            margin-top: 1rem;
        }

        .social-icons a {
            font-size: 1.8rem;
            transition: transform 0.3s ease;
        }

        .social-icons a:hover {
            transform: scale(1.2);
        }

        .contact-info p {
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
        }

        .newsletter {
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }

        .newsletter-form {
            display: flex;
            gap: 0.5rem;
            max-width: 300px;
        }

        .newsletter-form input {
            flex: 1;
            padding: 0.75rem;
            border: 1px solid #fff;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            outline: none;
        }

        body.dark .newsletter-form input {
            border-color: #555;
            background: rgba(255, 255, 255, 0.05);
        }

        .newsletter-form input::placeholder {
            color: #ddd;
        }

        body.dark .newsletter-form input::placeholder {
            color: #aaa;
        }

        .newsletter-form button {
            padding: 0.75rem 1rem;
            background: linear-gradient(to right, #34d058, #28a745);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        body.dark .newsletter-form button {
            background: linear-gradient(to right, #2cb44a, #1e7e34);
        }

        .newsletter-form button:hover {
            background: linear-gradient(to right, #28a745, #1e7e34);
        }

        body.dark .newsletter-form button:hover {
            background: linear-gradient(to right, #239b3b, #176b2a);
        }

        .copyright {
            margin-top: 2rem;
            font-size: 0.9rem;
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            padding-top: 1rem;
            text-align: center;
            width: 100%;
        }

        body.dark .copyright {
            border-top-color: rgba(255, 255, 255, 0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-container {
                flex-direction: column;
                gap: 0.5rem;
            }
            .navbar-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            .footer-container {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .footer-section {
                text-align: center;
            }
            .footer-section h3::after {
                left: 50%;
                transform: translateX(-50%);
            }
            .social-icons {
                justify-content: center;
            }
            .newsletter-form {
                margin: 0 auto;
            }
        }
    </style>
</head>
<body class="light">
<div id="app">
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ url('/') }}" class="navbar-brand">
                <span>🍔</span> {{ config('app.name', 'Food & Fruit Shop') }}
            </a>
            <ul class="navbar-links">
                @guest
                    @if (Route::has('login'))
                        <li><a href="{{ route('login') }}" class="btn btn-primary">Login</a></li>
                    @endif
                    @if (Route::has('register'))
                        <li><a href="{{ route('register') }}" class="btn btn-success">Register</a></li>
                    @endif
                @else
                    <li><a href="{{ route('user.dashboard') }}" class="btn btn-primary">Dashboard</a></li>
                    <li><a href="{{ route('menus.index') }}" class="btn btn-primary">Menus</a></li>
                    <li><a href="{{ route('orders.index') }}" class="btn btn-success">My Orders</a></li>
                    <li class="dropdown">
                        <a href="#" class="btn btn-primary">{{ Auth::user()->name }}</a>
                        <div class="dropdown-menu">
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest
                <li>
                    <button class="theme-toggle" title="Toggle Theme" onclick="toggleTheme()">
                        <span class="theme-icon">☀️</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ route('menus.index') }}">Menus</a></li>
                    <li><a href="{{ route('orders.index') }}">My Orders</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section contact-info">
                <h3>Contact Us</h3>
                <p>Address: 123 Food Street, Fresh City, FC 12345</p>
                <p>Email: <a href="mailto:info@foodfruitshop.com">info@foodfruitshop.com</a></p>
                <p>Phone: <a href="tel:+12345678901">+1 (234) 567-8901</a></p>
                <p>Support Hours: Mon-Fri, 9AM-6PM</p>
            </div>
            <div class="footer-section">
                <h3>Follow Us</h3>
                <div class="social-icons">
                    <a href="https://facebook.com" target="_blank" title="Facebook">📘</a>
                    <a href="https://instagram.com" target="_blank" title="Instagram">📸</a>
                    <a href="https://twitter.com" target="_blank" title="Twitter">🐦</a>
                    <a href="https://linkedin.com" target="_blank" title="LinkedIn">💼</a>
                </div>
                <p class="newsletter">Subscribe to our newsletter for exclusive deals!</p>
                <form class="newsletter-form" action="/subscribe" method="POST">
                    @csrf
                    <input type="email" name="email" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-success">Subscribe</button>
                </form>
            </div>
        </div>
        <div class="copyright">
            &copy; 2025 Food & Fruit Shop. All rights reserved. |
            <a href="#privacy">Privacy Policy</a> |
            <a href="#terms">Terms of Service</a>
        </div>
    </footer>
</div>

<script>
    // CSRF Token for AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Theme Toggle
    function toggleTheme() {
        const body = document.body;
        const themeIcon = document.querySelector('.theme-icon');
        if (body.classList.contains('light')) {
            body.classList.remove('light');
            body.classList.add('dark');
            themeIcon.textContent = '🌙';
            localStorage.setItem('theme', 'dark');
        } else {
            body.classList.remove('dark');
            body.classList.add('light');
            themeIcon.textContent = '☀️';
            localStorage.setItem('theme', 'light');
        }
    }

    // Load saved theme
    document.addEventListener('DOMContentLoaded', () => {
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.body.classList.add(savedTheme);
        document.querySelector('.theme-icon').textContent = savedTheme === 'light' ? '☀️' : '🌙';
    });

    // Navbar dropdown hover animation
    document.querySelectorAll('.dropdown').forEach(dropdown => {
        dropdown.addEventListener('mouseenter', () => {
            const menu = dropdown.querySelector('.dropdown-menu');
            menu.style.display = 'block';
        });
        dropdown.addEventListener('mouseleave', () => {
            const menu = dropdown.querySelector('.dropdown-menu');
            menu.style.display = 'none';
        });
    });

    // Optional click feedback for buttons
    document.querySelectorAll('.btn').forEach(button => {
        button.addEventListener('click', () => {
            button.style.transform = 'translateY(0)';
            button.style.boxShadow = 'none';
            setTimeout(() => {
                button.style.transform = 'translateY(-2px)';
                button.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.2)';
            }, 200);
        });
    });

    // Newsletter form submission
    document.querySelector('.newsletter-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.target;
        const button = form.querySelector('button');
        button.textContent = 'Subscribing...';
        button.disabled = true;

        try {
            const response = await fetch('/subscribe', {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            if (response.ok) {
                alert('Subscribed successfully!');
                form.reset();
            } else {
                alert('Failed to subscribe. Please try again.');
            }
        } catch (err) {
            alert('An error occurred. Please try again.');
        } finally {
            button.textContent = 'Subscribe';
            button.disabled = false;
        }
    });
</script>
</body>
</html>
