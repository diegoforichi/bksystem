<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class EnsureBackupBasicAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('backup_auth') === true) {
            return $next($request);
        }

        $username = config('backup.admin_user');
        $passwordHash = config('backup.admin_password_hash');

        if (! $username || ! $passwordHash) {
            return response('Panel de respaldos no configurado.', 503);
        }

        $providedUser = $request->getUser();
        $providedPassword = $request->getPassword();

        $realm = config('app.name').' Respaldos';

        if (! $providedUser || ! $providedPassword) {
            return $this->unauthorizedResponse($realm);
        }

        $isValid = hash_equals($username, $providedUser)
            && Hash::check($providedPassword, $passwordHash);

        if (! $isValid) {
            return $this->unauthorizedResponse($realm);
        }

        $request->session()->put('backup_auth', true);
        $request->session()->migrate(true);

        return $next($request);
    }

    private function unauthorizedResponse(string $realm): Response
    {
        return response('Credenciales inválidas.', 401, [
            'WWW-Authenticate' => sprintf('Basic realm="%s"', $realm),
        ]);
    }
}
