<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Password - Food & Fruit Shop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(to bottom, #f7f7f7, #e0e0e0);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: auto;
        }

        /* Container */
        .container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        /* Card */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        }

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
            color: #333;
            line-height: 1.6;
        }

        /* Form */
        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 1.25rem;
        }

        .form-group label {
            flex: 0 0 150px;
            text-align: right;
            margin-right: 1rem;
            font-weight: bold;
            color: #333;
        }

        .form-group .input-container {
            flex: 1;
            position: relative;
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
            position: absolute;
            width: 100%;
        }

        /* Actions */
        .form-actions {
            display: flex;
            justify-content: flex-start;
            padding-left: 150px;
            gap: 1rem;
            align-items: center;
        }

        .form-actions button {
            background: linear-gradient(to right, #ff6b6b, #ff8e53);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .form-actions button:hover {
            background: linear-gradient(to right, #ef4444, #f97316);
            transform: translateY(-2px);
        }

        .form-actions button:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        .form-actions a {
            color: #ff8e53;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            transition: color 0.3s ease, transform 0.2s ease;
        }

        .form-actions a:hover {
            color: #f97316;
            transform: translateY(-1px);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            animation: fadeIn 0.8s ease-in-out;
        }

        /* Background Animation */
        body::before {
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

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Responsive */
        @media (max-width: 600px) {
            .container {
                padding: 0 15px;
            }
            .card-header {
                font-size: 1.2rem;
            }
            .form-group {
                flex-direction: column;
                align-items: flex-start;
            }
            .form-group label {
                text-align: left;
                margin-bottom: 0.5rem;
                margin-right: 0;
            }
            .form-actions {
                padding-left: 0;
                justify-content: center;
                flex-direction: column;
                gap: 0.75rem;
            }
            .form-actions button,
            .form-actions a {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header">Confirm Password</div>
        <div class="card-body">
            <p>Please confirm your password before continuing.</p>
            <form method="POST" action="/password/confirm">
                <input type="hidden" name="_token" value="csrf-token">
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-container">
                        <input id="password" type="password" name="password" required autocomplete="current-password">
                        <!-- Example error handling; replace with actual logic -->
                        <!-- <span class="error">Incorrect password</span> -->
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit">Confirm Password</button>
                    <a href="/password/reset">Forgot Your Password?</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Dynamic input focus animation
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('focus', () => {
            input.style.transform = 'scale(1.02)';
        });
        input.addEventListener('blur', () => {
            input.style.transform = 'scale(1)';
        });
    });

    // Form submission feedback
    document.querySelector('form').addEventListener('submit', (e) => {
        // e.preventDefault(); // Uncomment for testing
        const button = e.target.querySelector('button');
        button.textContent = 'Confirming...';
        button.disabled = true;
        setTimeout(() => {
            button.textContent = 'Confirm Password';
            button.disabled = false;
        }, 1000); // Simulate async submission
    });

    // Dynamic link hover animation
    document.querySelectorAll('.form-actions a').forEach(link => {
        link.addEventListener('mouseenter', () => {
            link.style.transform = 'translateY(-2px)';
        });
        link.addEventListener('mouseleave', () => {
            link.style.transform = 'translateY(0)';
        });
    });
</script>
</body>
</html>
