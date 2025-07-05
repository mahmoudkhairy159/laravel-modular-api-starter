<!DOCTYPE html>
<html>

<head>
    <title>Authentication Failed</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .error-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
            margin: 20px;
        }

        .error-icon {
            font-size: 48px;
            color: #dc3545;
            margin-bottom: 20px;
        }

        .error-title {
            color: #dc3545;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .error-message {
            color: #6c757d;
            font-size: 16px;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        .retry-button {
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .retry-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="error-container">
        <div class="error-icon">⚠️</div>
        <h1 class="error-title">Authentication Failed</h1>
        <p class="error-message">{{ $error ?? 'An error occurred during authentication. Please try again.' }}</p>

        <script>
            window.addEventListener('load', () => {
                // Send message to parent window
                window.opener.postMessage({
                    type: 'SKOLON_AUTH_ERROR',
                    payload: {
                        error: '{{ $error ?? 'Authentication failed' }}'
                    }
                }, '*');

                // Auto-close popup after 3 seconds
                setTimeout(() => {
                    window.close();
                }, 3000);
            });
        </script>


    </div>

   
</body>

</html>
