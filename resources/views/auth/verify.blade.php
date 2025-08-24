<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - Food & Fruit Shop</title>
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

        /* Alert */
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

        /* Form */
        .resend-form {
            display: inline;
        }

        .resend-button {
            background: none;
            border: none;
            color: #ff8e53;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0;
            cursor: pointer;
            text-decoration: underline;
            transition: color 0.3s ease, transform 0.2s ease;
        }

        .resend-button:hover {
            color: #f97316;
            transform: translateY(-1px);
        }

        .resend-button:disabled {
            color: #ccc;
            cursor: not-allowed;
            text-decoration: none;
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
            .card-body {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header">Verify Your Email Address</div>
        <div class="card-body">
            <!-- Replace 'resent' condition with JS-driven logic -->
            <div id="alert-success" class="alert-success" style="display: none;">
                A fresh verification link has been sent to your email address.
            </div>
            <p>
                Before proceeding, please check your email for a verification link.
                If you did not receive the email,
            <form class="resend-form" method="POST" action="/verification/resend">
                <input type="hidden" name="_token" value="csrf-token">
                <button type="submit" class="resend-button">click here to request another</button>.
            </form>
            </p>
        </div>
    </div>
</div>

<script>
    // Handle form submission for resending verification email
    document.querySelector('.resend-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const button = e.target.querySelector('.resend-button');
        button.textContent = 'Sending...';
        button.disabled = true;

        // Simulate API call (replace with actual fetch to /verification/resend)
        setTimeout(() => {
            // Show success alert
            const alert = document.getElementById('alert-success');
            alert.style.display = 'block';

            // Reset button
            button.textContent = 'click here to request another';
            button.disabled = false;

            // Hide alert after 5 seconds
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
        }, 1000); // Simulate async request
    });

    // Dynamic button hover animation
    const resendButton = document.querySelector('.resend-button');
    resendButton.addEventListener('mouseenter', () => {
        if (!resendButton.disabled) {
            resendButton.style.transform = 'translateY(-2px)';
        }
    });
    resendButton.addEventListener('mouseleave', () => {
        resendButton.style.transform = 'translateY(0)';
    });
</script>
</body>
</html>
