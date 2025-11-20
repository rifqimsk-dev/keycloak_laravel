<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class KeycloakController extends Controller
{
    // Redirect ke Keycloak
    public function redirectToProvider()
    {
        // jika butuh stateless (mis. API / SPA), pakai ->stateless()
        return Socialite::driver('keycloak')
        ->scopes(['openid', 'profile', 'email'])
        ->redirect();
    }

    // Callback dari Keycloak
    public function handleProviderCallback(Request $request)
    {
        // ambil user dari provider
        // jika anda menggunakan state/CSRF dari Laravel gunakan tanpa stateless
        $kcUser = Socialite::driver('keycloak')->user();

        // $kcUser->token, ->refreshToken, ->expiresIn, ->getId(), ->getNickname(), ->getName(), ->getEmail()
        $email = $kcUser->getEmail();
        $providerId = $kcUser->getId();

        // temukan atau buat user lokal
        $user = User::where('provider', 'keycloak')
                    ->where('provider_id', $providerId)
                    ->orWhere('email', $email)
                    ->first();

        if (!$user) {
            $user = User::create([
                'name' => $kcUser->getName() ?? $kcUser->getNickname() ?? $email,
                'email' => $email,
                'password' => bcrypt(uniqid()), // password dummy karena SSO
                'provider' => 'keycloak',
                'provider_id' => $providerId,
            ]);
        } else {
            // jika user ada tapi belum set provider
            if (!$user->provider) {
                $user->provider = 'keycloak';
                $user->provider_id = $providerId;
            }
        }

        // simpan token
        $user->access_token = $kcUser->token;
        $user->refresh_token = $kcUser->refreshToken ?? $user->refresh_token;
        $user->token_expires_at = $kcUser->expiresIn ? Carbon::now()->addSeconds($kcUser->expiresIn) : null;
        $user->save();

        // login user di Laravel
        Auth::login($user, true);

        // redirect ke dashboard atau halaman tujuan
        return redirect()->intended('/dashboard');
        // Debug dulu token
        // dd([
        //     'access_token'  => $kcUser->token,
        //     'refresh_token' => $kcUser->refreshToken,
        //     'id_token'      => $kcUser->id_token,
        //     'raw'           => $kcUser,
        // ]);
    }

    // Logout: logout dari Laravel lalu redirect ke Keycloak end_session_endpoint (SSO logout)
    public function logout() {
        // Logout of your app.
        Auth::logout();
        
        // The user will not be redirected back.
        return redirect(Socialite::driver('keycloak')->getLogoutUrl());
        
        // The URL the user is redirected to after logout.
        $redirectUri = Config::get('app.url');
        
        // Keycloak v18+ does support a post_logout_redirect_uri in combination with a
        // client_id or an id_token_hint parameter or both of them.
        // NOTE: You will need to set valid post logout redirect URI in Keycloak.
        return redirect(Socialite::driver('keycloak')->getLogoutUrl($redirectUri, env('KEYCLOAK_CLIENT_ID')));
        return redirect(Socialite::driver('keycloak')->getLogoutUrl($redirectUri, null, 'YOUR_ID_TOKEN_HINT'));
        return redirect(Socialite::driver('keycloak')->getLogoutUrl($redirectUri, env('KEYCLOAK_CLIENT_ID'), 'YOUR_ID_TOKEN_HINT'));
        
        // You may add additional allowed parameters as listed in
        // https://openid.net/specs/openid-connect-rpinitiated-1_0.html
        return redirect(Socialite::driver('keycloak')->getLogoutUrl($redirectUri, CLIENT_ID, null, ['state' => '...'], ['ui_locales' => 'de-DE']));
        
        // Keycloak before v18 does support a redirect URL
        // to redirect back to Keycloak.
        return redirect(Socialite::driver('keycloak')->getLogoutUrl($redirectUri));
    }
}
