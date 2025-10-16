# Facebook Login Setup Instructions

This guide will help you set up Facebook login for your Laravel portfolio application.

## Prerequisites

1. Laravel Socialite is already installed in this project
2. The database migration for Facebook fields has been applied
3. The Facebook authentication controller and routes are configured

## Step 1: Create a Facebook App

1. Go to [Facebook Developers](https://developers.facebook.com/)
2. Click "Create App" or "Add a New App"
3. Choose "Consumer" or "None" as the app type
4. Fill in the required information:
   - **App Name**: Your portfolio app name
   - **Contact Email**: Your email address
   - **App Purpose**: Select appropriate option

## Step 2: Configure Facebook Login

1. In your Facebook app dashboard, go to "Products" in the sidebar
2. Find "Facebook Login" and click "Set up"
3. Choose "Web" as the platform
4. Enter your site URL: `http://localhost:8000` (for local development)

## Step 3: Configure OAuth Settings

1. Go to "Facebook Login" → "Settings"
2. Add the following to **Valid OAuth Redirect URIs**:
   - For local development: `http://localhost:8000/auth/facebook/callback`
   - For production: `https://yourdomain.com/auth/facebook/callback`

## Step 4: Get Your App Credentials

1. Go to "Settings" → "Basic" in your Facebook app
2. Copy the **App ID** and **App Secret**
3. **Important**: Click "Show" to reveal the App Secret

## Step 5: Configure Environment Variables

1. Copy the Facebook credentials from Step 4
2. Open your `.env` file and add:

```env
FACEBOOK_CLIENT_ID=your_app_id_here
FACEBOOK_CLIENT_SECRET=your_app_secret_here
FACEBOOK_REDIRECT_URI=http://localhost:8000/auth/facebook/callback
```

**For production**, make sure to:
- Update the `FACEBOOK_REDIRECT_URI` to your production domain
- Add your production domain to the Facebook app's Valid OAuth Redirect URIs

## Step 6: Test the Integration

1. Start your Laravel development server:
   ```bash
   php artisan serve
   ```

2. Navigate to the login page: `http://localhost:8000/login`
3. Click the "Continue with Facebook" button
4. You should be redirected to Facebook for authentication

## Troubleshooting

### Common Issues:

1. **"URL Blocked"**: Make sure your redirect URI is added to Facebook app settings
2. **"App Not Set Up"**: Ensure Facebook Login product is properly configured
3. **"Invalid OAuth access token"**: Check that your App Secret is correct

### Security Notes:

- Never commit your `.env` file with real credentials to version control
- Use different Facebook apps for development and production
- Regularly review your Facebook app's permissions and settings

### Additional Facebook Features:

You can extend this implementation to request additional permissions:
- `user_photos` - to access user's photos
- `user_posts` - to access user's posts
- `user_location` - to access user's location

Just add them to the `scopes()` method in the controller:
```php
return Socialite::driver('facebook')
    ->scopes(['email', 'user_photos'])
    ->redirect();
```

## Features Included

✅ **User Registration**: New users are automatically created when they sign in with Facebook  
✅ **Account Linking**: Existing users with matching emails get their Facebook account linked  
✅ **Avatar Sync**: Profile pictures from Facebook are automatically saved  
✅ **Email Verification**: Facebook emails are considered verified  
✅ **Secure Passwords**: Random passwords are generated for Facebook users  
✅ **Error Handling**: Proper error messages and fallback behavior  

## Next Steps

- Consider adding other social providers (Google, Twitter, etc.)
- Implement profile picture display in the user dashboard
- Add option to disconnect Facebook account
- Set up Facebook app for production environment