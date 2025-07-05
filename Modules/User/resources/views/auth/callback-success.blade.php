<!DOCTYPE html>
<html>

<head>
    <title>Authentication Successful</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>
    <script>
        // Store token and close popup


        window.addEventListener('load', () => {
            // Send message to parent window
            window.opener.postMessage({
                type: 'SKOLON_AUTH_SUCCESS',
                payload: {
                    token: '{{ $token }}',
                    user: @json($user),
                    skolon_access_token: '{{ $skolon_access_token }}',
                    role: '{{ $role }}'
                }
            }, '*');

            // Close popup after a short delay to ensure message is sent
            setTimeout(() => {
                window.close();
            }, 100);
        });
    </script>
    <div style="text-align: center; padding: 50px; font-family: Arial, sans-serif;">
        <h2>Authentication Successful</h2>
        <p>Redirecting...</p>
        <div style="margin-top: 20px;">
            <div
                style="border: 4px solid #f3f3f3; border-top: 4px solid #3498db; border-radius: 50%; width: 40px; height: 40px; animation: spin 2s linear infinite; margin: 0 auto;">
            </div>
        </div>
    </div>

    <style>
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</body>

</html>
