# Skolon OAuth Integration Guide

This guide shows how to implement Skolon OAuth authentication using both **SPA (JSON)** and **Popup/Redirect** strategies.

## Backend Implementation

The backend now supports dual response modes:

### 1. SPA/JSON Mode
- Triggered when: `request()->expectsJson()` or `?spa=true` parameter
- Returns: JSON response with JWT token and user data

### 2. Popup/Redirect Mode  
- Triggered when: Regular browser request (no JSON headers)
- Returns: HTML page that handles token storage and parent communication

## Frontend Implementation Strategies

### Strategy 1: Popup Window (Recommended for SPAs)

```javascript
class SkolonAuthPopup {
    constructor() {
        this.authWindow = null;
        this.authPromise = null;
    }

    /**
     * Initiate OAuth flow in popup window
     */
    async login() {
        return new Promise((resolve, reject) => {
            // Open popup window
            const authUrl = '/api/user/v1/auth/skolon/redirect';
            this.authWindow = window.open(
                authUrl, 
                'skolon-auth', 
                'width=500,height=600,scrollbars=yes,resizable=yes'
            );

            // Listen for messages from popup
            const messageHandler = (event) => {
                if (event.data.type === 'SKOLON_AUTH_SUCCESS') {
                    // Clean up
                    window.removeEventListener('message', messageHandler);
                    this.authWindow = null;

                    // Store tokens
                    localStorage.setItem('jwt_token', event.data.token);
                    localStorage.setItem('user_data', JSON.stringify(event.data.user));
                    
                    if (event.data.skolon_access_token) {
                        localStorage.setItem('skolon_access_token', event.data.skolon_access_token);
                    }

                    resolve({
                        token: event.data.token,
                        user: event.data.user,
                        skolon_access_token: event.data.skolon_access_token
                    });

                } else if (event.data.type === 'SKOLON_AUTH_ERROR') {
                    // Clean up
                    window.removeEventListener('message', messageHandler);
                    this.authWindow = null;

                    reject(new Error(event.data.error));

                } else if (event.data.type === 'SKOLON_AUTH_RETRY') {
                    // User clicked retry - start over
                    this.login().then(resolve).catch(reject);
                }
            };

            // Listen for popup messages
            window.addEventListener('message', messageHandler);

            // Handle popup being closed manually
            const checkClosed = setInterval(() => {
                if (this.authWindow && this.authWindow.closed) {
                    clearInterval(checkClosed);
                    window.removeEventListener('message', messageHandler);
                    this.authWindow = null;
                    reject(new Error('Authentication was cancelled'));
                }
            }, 1000);
        });
    }

    /**
     * Check if user is authenticated
     */
    isAuthenticated() {
        return !!localStorage.getItem('jwt_token');
    }

    /**
     * Get stored user data
     */
    getUser() {
        const userData = localStorage.getItem('user_data');
        return userData ? JSON.parse(userData) : null;
    }

    /**
     * Logout user
     */
    logout() {
        localStorage.removeItem('jwt_token');
        localStorage.removeItem('user_data');
        localStorage.removeItem('skolon_access_token');
    }
}

// Usage Example
const auth = new SkolonAuthPopup();

document.getElementById('loginBtn').addEventListener('click', async () => {
    try {
        const result = await auth.login();
        console.log('Login successful:', result);
        
        // Redirect to dashboard or update UI
        window.location.href = '/dashboard';
        
    } catch (error) {
        console.error('Login failed:', error.message);
        alert('Login failed: ' + error.message);
    }
});
```

### Strategy 2: AJAX/Fetch (For SPA Direct Integration)

```javascript
class SkolonAuthAjax {
    constructor() {
        this.baseURL = '/api/user/v1/auth/skolon';
    }

    /**
     * Handle OAuth callback with code parameter
     */
    async handleCallback(code) {
        try {
            const response = await fetch(`${this.baseURL}/callback?code=${code}&spa=true`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success) {
                // Store tokens
                localStorage.setItem('jwt_token', data.data.authentication.jwt_token);
                localStorage.setItem('user_data', JSON.stringify(data.data.user));
                
                if (data.data.authentication.skolon_access_token) {
                    localStorage.setItem('skolon_access_token', data.data.authentication.skolon_access_token);
                }

                return data.data;
            } else {
                throw new Error(data.message || 'Authentication failed');
            }
        } catch (error) {
            console.error('Authentication failed:', error);
            throw error;
        }
    }

    /**
     * Initiate OAuth flow (full page redirect)
     */
    redirectToAuth() {
        window.location.href = `${this.baseURL}/redirect`;
    }
}

// Usage for callback handling
const authAjax = new SkolonAuthAjax();

// Check if we're on the callback page with a code
const urlParams = new URLSearchParams(window.location.search);
const code = urlParams.get('code');

if (code) {
    authAjax.handleCallback(code)
        .then(data => {
            console.log('Authentication successful:', data);
            // Redirect to main app
            window.location.href = '/dashboard';
        })
        .catch(error => {
            console.error('Authentication failed:', error);
            // Redirect to login page
            window.location.href = '/login';
        });
}
```

### Strategy 3: React Hook Implementation

```jsx
import { useState, useEffect } from 'react';

const useSkolonAuth = () => {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);

    // Check for existing authentication on mount
    useEffect(() => {
        const token = localStorage.getItem('jwt_token');
        const userData = localStorage.getItem('user_data');
        
        if (token && userData) {
            setUser(JSON.parse(userData));
        }
    }, []);

    const loginWithPopup = () => {
        return new Promise((resolve, reject) => {
            setLoading(true);
            setError(null);

            const authUrl = '/api/user/v1/auth/skolon/redirect';
            const authWindow = window.open(
                authUrl,
                'skolon-auth',
                'width=500,height=600,scrollbars=yes,resizable=yes'
            );

            const messageHandler = (event) => {
                if (event.data.type === 'SKOLON_AUTH_SUCCESS') {
                    window.removeEventListener('message', messageHandler);
                    
                    // Store tokens
                    localStorage.setItem('jwt_token', event.data.token);
                    localStorage.setItem('user_data', JSON.stringify(event.data.user));
                    
                    if (event.data.skolon_access_token) {
                        localStorage.setItem('skolon_access_token', event.data.skolon_access_token);
                    }

                    setUser(event.data.user);
                    setLoading(false);
                    resolve(event.data);

                } else if (event.data.type === 'SKOLON_AUTH_ERROR') {
                    window.removeEventListener('message', messageHandler);
                    setError(event.data.error);
                    setLoading(false);
                    reject(new Error(event.data.error));
                }
            };

            window.addEventListener('message', messageHandler);

            // Handle popup closed manually
            const checkClosed = setInterval(() => {
                if (authWindow.closed) {
                    clearInterval(checkClosed);
                    window.removeEventListener('message', messageHandler);
                    setLoading(false);
                    reject(new Error('Authentication was cancelled'));
                }
            }, 1000);
        });
    };

    const logout = () => {
        localStorage.removeItem('jwt_token');
        localStorage.removeItem('user_data');
        localStorage.removeItem('skolon_access_token');
        setUser(null);
    };

    return {
        user,
        loading,
        error,
        loginWithPopup,
        logout,
        isAuthenticated: !!user
    };
};

// Component usage
const LoginButton = () => {
    const { loginWithPopup, loading, error } = useSkolonAuth();

    const handleLogin = async () => {
        try {
            await loginWithPopup();
            // Success - user will be updated automatically
        } catch (error) {
            console.error('Login failed:', error);
        }
    };

    return (
        <div>
            <button onClick={handleLogin} disabled={loading}>
                {loading ? 'Authenticating...' : 'Login with Skolon'}
            </button>
            {error && <p style={{ color: 'red' }}>Error: {error}</p>}
        </div>
    );
};
```

### Strategy 4: Vue.js Composition API

```javascript
import { ref, onMounted } from 'vue';

export const useSkolonAuth = () => {
    const user = ref(null);
    const loading = ref(false);
    const error = ref(null);

    onMounted(() => {
        const token = localStorage.getItem('jwt_token');
        const userData = localStorage.getItem('user_data');
        
        if (token && userData) {
            user.value = JSON.parse(userData);
        }
    });

    const loginWithPopup = () => {
        return new Promise((resolve, reject) => {
            loading.value = true;
            error.value = null;

            const authUrl = '/api/user/v1/auth/skolon/redirect';
            const authWindow = window.open(
                authUrl,
                'skolon-auth',
                'width=500,height=600,scrollbars=yes,resizable=yes'
            );

            const messageHandler = (event) => {
                if (event.data.type === 'SKOLON_AUTH_SUCCESS') {
                    window.removeEventListener('message', messageHandler);
                    
                    // Store tokens
                    localStorage.setItem('jwt_token', event.data.token);
                    localStorage.setItem('user_data', JSON.stringify(event.data.user));
                    
                    if (event.data.skolon_access_token) {
                        localStorage.setItem('skolon_access_token', event.data.skolon_access_token);
                    }

                    user.value = event.data.user;
                    loading.value = false;
                    resolve(event.data);

                } else if (event.data.type === 'SKOLON_AUTH_ERROR') {
                    window.removeEventListener('message', messageHandler);
                    error.value = event.data.error;
                    loading.value = false;
                    reject(new Error(event.data.error));
                }
            };

            window.addEventListener('message', messageHandler);
        });
    };

    const logout = () => {
        localStorage.removeItem('jwt_token');
        localStorage.removeItem('user_data');
        localStorage.removeItem('skolon_access_token');
        user.value = null;
    };

    return {
        user,
        loading,
        error,
        loginWithPopup,
        logout,
        isAuthenticated: computed(() => !!user.value)
    };
};
```

## Testing Both Strategies

### Test Popup Strategy
1. Open your SPA
2. Click login button
3. Popup should open with Skolon OAuth
4. After authentication, popup closes and tokens are stored

### Test Direct Integration
1. Navigate to `/api/user/v1/auth/skolon/redirect` 
2. Complete OAuth flow
3. Should redirect back with token handling

### Test JSON Response
Add `?spa=true` to callback URL or send `Accept: application/json` header to get JSON response instead of HTML.

## Security Considerations

1. **Origin Validation**: The popup strategy validates `window.opener` to ensure secure communication
2. **Token Storage**: Consider using httpOnly cookies for production instead of localStorage
3. **HTTPS**: Always use HTTPS in production
4. **CSP**: Configure Content Security Policy to allow popup communications

## Troubleshooting

### Popup Blocked
```javascript
const authWindow = window.open(authUrl, 'skolon-auth', 'width=500,height=600');
if (!authWindow) {
    alert('Please allow popups for this site to enable authentication');
}
```

### Token Refresh
Implement token refresh logic for long-running applications:

```javascript
// Check token expiry and refresh if needed
const checkTokenExpiry = () => {
    const token = localStorage.getItem('jwt_token');
    if (token) {
        // Decode JWT and check expiry
        // Implement refresh logic if needed
    }
};

setInterval(checkTokenExpiry, 60000); // Check every minute
```

This implementation gives you maximum flexibility to use either popup-based authentication (great for SPAs) or traditional redirect-based authentication, while maintaining the same backend endpoint. 
