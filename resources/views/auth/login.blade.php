@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">Login</div>
            <div class="card-body">
                @if (session('error'))
                    <div class="alert-error">
                        {{ session('error') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('login') }}" id="login-form">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password">
                        @error('password')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember">Remember Me</label>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Login</button>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="btn btn-link">Forgot Your Password?</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .card-header {
            background: linear-gradient(to right, #34d058, #28a745);
            color: white;
            font-weight: bold;
            padding: 1rem;
            text-align: center;
            font-size: 1.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #333;
        }

        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus {
            border-color: #ff8e53;
            box-shadow: 0 0 0 3px rgba(255, 142, 83, 0.2);
        }

        .form-group .error {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: block;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .checkbox-group input[type="checkbox"] {
            width: 1.25rem;
            height: 1.25rem;
            accent-color: #28a745;
        }

        .checkbox-group label {
            color: #333;
            font-size: 0.95rem;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .form-actions .btn-link {
            color: #28a745;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .form-actions .btn-link:hover {
            color: #1e7e34;
        }

        .alert-error {
            background: linear-gradient(to right, #ef4444, #f97316);
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            text-align: center;
            animation: slideIn 0.5s ease-in-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @media (max-width: 600px) {
            .card-header {
                font-size: 1.2rem;
            }
            .form-actions {
                flex-direction: column;
                gap: 0.75rem;
            }
        }
    </style>

    <script>
        // Pass Laravel route to JavaScript
        const redirectUrl = '{{ route("user.dashboard") }}';

        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', () => {
                input.style.transform = 'scale(1.02)';
            });
            input.addEventListener('blur', () => {
                input.style.transform = 'scale(1)';
            });
        });

        document.querySelector('#login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const button = e.target.querySelector('button');
            const alert = document.querySelector('.alert-error') || document.createElement('div');
            if (!alert.className) {
                alert.className = 'alert-error';
                document.querySelector('.card-body').prepend(alert);
            }
            button.textContent = 'Logging in...';
            button.disabled = true;
            alert.style.display = 'none';

            try {
                const response = await fetch('{{ route("login") }}', {
                    method: 'POST',
                    body: new FormData(e.target),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                if (response.ok) {
                    window.location.href = redirectUrl; // Redirect to user.dashboard
                } else {
                    const error = await response.json();
                    alert.textContent = error.message || 'Login failed. Please check your credentials.';
                    alert.style.display = 'block';
                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 5000);
                }
            } catch (err) {
                alert.textContent = 'An error occurred. Please try again.';
                alert.style.display = 'block';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 5000);
            } finally {
                button.textContent = 'Login';
                button.disabled = false;
            }
        });
    </script>
@endsection
