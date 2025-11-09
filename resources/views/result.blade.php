<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TypingDNA Result - {{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" />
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
        .result-container {
            background: white;
            padding: 3rem;
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            text-align: center;
            max-width: 400px;
            width: 90%;
            transition: transform 0.3s ease;
        }
        .result-container:hover {
            transform: translateY(-5px);
        }
        h2 {
            color: #4a5568;
            margin-bottom: 1rem;
            font-size: 1.5rem;
            font-weight: 600;
        }
        .success {
            color: #48bb78;
        }
        .error {
            color: #f56565;
        }
        p {
            color: #718096;
            margin-bottom: 2rem;
            line-height: 1.5;
        }
        .btn-home {
            background: #4a5568;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 500;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: background 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-home:hover {
            background: #2d3748;
        }
    </style>
</head>
<body>
<div class="result-container">
    @php
        $resultLower = strtolower($result);
    @endphp
    @if (str_contains($resultLower, 'success') || str_contains($resultLower, 'verified') || str_contains($resultLower, 'authentication successful'))
        <h2 class="success">Verification Successful!</h2>
        <p>Your identity has been confirmed securely. Welcome back.</p>
    @else
        <h2 class="error">Verification Failed</h2>
        <p>Please try again or contact support if the issue persists.</p>
    @endif
    <h3>{{ $result }}</h3>
    <a href="/" class="btn-home">Return to Home</a>
</div>
</body>
</html>
