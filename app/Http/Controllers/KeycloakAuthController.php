<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class KeycloakAuthController extends Controller
{
    public function redirectToLogin()
    {
        $redirectUri = urlencode(config('keycloak.callback_uri'));
        $clientId    = config('keycloak.client_id');
        $realm       = config('keycloak.realm');
        $host        = config('keycloak.base_url');

        $url = "{$host}/realms/{$realm}/protocol/openid-connect/auth"
            . "?client_id={$clientId}"
            . "&redirect_uri={$redirectUri}"
            . "&response_type=code";

        return redirect()->away($url);
    }

    public function callback(Request $request)
    {
        if (!$request->code) {
            return abort(403, 'Authorization code missing');
        }

        $tokenUrl = config('keycloak.base_url') . "/realms/" . config('keycloak.realm') . "/protocol/openid-connect/token";

        $response = Http::asForm()->post($tokenUrl, [
            'grant_type' => 'authorization_code',
            'client_id' => config('keycloak.client_id'),
            'client_secret' => config('keycloak.client_secret'),
            'redirect_uri' => config('keycloak.callback_uri'),
            'code' => $request->code,
        ]);

        if (!$response->successful()) {
            return abort(403, 'Token exchange failed');
        }

        $tokenData = $response->json();

        // simpan token di session
        session([
            'keycloak_token' => $tokenData['access_token'],
            'keycloak_refresh_token' => $tokenData['refresh_token'],
        ]);

        return redirect('/dashboard');
    }

    public function logout()
    {
        session()->forget('keycloak_token');
        session()->forget('keycloak_refresh_token');

        Auth::logout();

        return redirect('/');
    }
}
