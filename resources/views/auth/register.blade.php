@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">Register</div>
            <div class="card-body">
                @if (session('error'))
                    <div class="alert-error">
                        {{ session('error') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('register') }}" id="register-form">
                    @csrf
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                        @error('name')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" required>
                        @error('password')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password-confirm">Confirm Password</label>
                        <input id="password-confirm" type="password" name="password_confirmation" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .card-header {
            background: linear-gradient(to right, #ff6b6b, #ff8e53);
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

        .form-group input {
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

        .form-actions {
            text-align: center;
        }

        .form-actions .btn {
            padding: 0.75rem 1.5rem;
            font-weight: 600;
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
            .form-actions .btn {
                width: 100%;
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

        document.querySelector('#register-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const button = e.target.querySelector('button');
            const alert = document.querySelector('.alert-error') || document.createElement('div');
            if (!alert.className) {
                alert.className = 'alert-error';
                document.querySelector('.card-body').prepend(alert);
            }
            button.textContent = 'Registering...';
            button.disabled = true;
            alert.style.display = 'none';

            try {
                const response = await fetch('{{ route("register") }}', {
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
                    alert.textContent = error.message || 'Registration failed. Please check your details.';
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
                button.textContent = 'Register';
                button.disabled = false;
            }
        });
    </script>
@endsection
