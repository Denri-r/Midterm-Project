<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    /**
     * Redirect the user to the Facebook authentication page.
     */
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')
            ->scopes(['email'])
            ->redirect();
    }

    /**
     * Obtain the user information from Facebook.
     */
    public function handleFacebookCallback()
    {
        try {
            $facebookUser = Socialite::driver('facebook')->user();
            
            // Check if user already exists with this Facebook ID
            $existingUser = User::where('facebook_id', $facebookUser->getId())->first();
            
            if ($existingUser) {
                // User exists, log them in
                Auth::login($existingUser);
                return redirect()->intended(route('dashboard'));
            }
            
            // Get email, use a fallback if not provided by Facebook
            $email = $facebookUser->getEmail();
            if (!$email) {
                // Create a fallback email using Facebook ID
                $email = $facebookUser->getId() . '@facebook.local';
            }
            
            // Check if user exists with the same email (only if real email)
            if ($facebookUser->getEmail()) {
                $existingEmailUser = User::where('email', $facebookUser->getEmail())->first();
                
                if ($existingEmailUser) {
                    // Link Facebook account to existing user
                    $existingEmailUser->update([
                        'facebook_id' => $facebookUser->getId(),
                        'avatar' => $facebookUser->getAvatar(),
                    ]);
                    
                    Auth::login($existingEmailUser);
                    return redirect()->intended(route('dashboard'));
                }
            }
            
            // Create new user
            $newUser = User::create([
                'name' => $facebookUser->getName(),
                'email' => $email,
                'facebook_id' => $facebookUser->getId(),
                'avatar' => $facebookUser->getAvatar(),
                'password' => Hash::make(Str::random(24)), // Random password since they'll login via Facebook
                'email_verified_at' => $facebookUser->getEmail() ? now() : null, // Only verify if real email
            ]);
            
            Auth::login($newUser);
            return redirect()->intended(route('dashboard'));
            
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Something went wrong with Facebook login. Please try again.');
        }
    }
}
