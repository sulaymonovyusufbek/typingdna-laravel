<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <script src="https://cdn.typingdna.com/verify/typingdna-verify.js"></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Secure Login</title>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600">
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            color: #333;
        }
        .login-container {
            background: white;
            padding: 3rem;
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            text-align: center;
            max-width: 400px;
            width: 90%;
            transition: transform 0.3s ease;
        }
        .login-container:hover {
            transform: translateY(-5px);
        }
        h1 {
            color: #4a5568;
            margin-bottom: 1rem;
            font-size: 2rem;
            font-weight: 600;
        }
        p {
            color: #718096;
            margin-bottom: 2rem;
            line-height: 1.5;
        }
        .typingDNA-verify {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 500;
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px 0 rgba(102, 126, 234, 0.39);
            width: 100%;
        }
        .typingDNA-verify:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px 0 rgba(102, 126, 234, 0.5);
        }
        .typingDNA-verify:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
<div class="login-container">
    <h1>Welcome Back</h1>
    <p>Secure your account with advanced typing biometrics. Click below to verify your identity.</p>
    <button class="typingDNA-verify"
            data-typingdna-client-id="{{ $clientId }}"
            data-typingdna-application-id="{{ $applicationId }}"
            data-typingdna-payload="{{ $payload }}"
            data-typingdna-callback-fn="callbackFn">
        Verify your identity
    </button>
</div>
<script>
    function callbackFn({ otp }) {
        window.location.href = `/result?otp=${otp}`;
    }
</script>
</body>
</html>
