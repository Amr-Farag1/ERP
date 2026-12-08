<?php

namespace App\Http\Middleware;

use App\Support\Permissions;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(403);
        }
        $permission = $permission ?? $this->getPermission($request->route()?->getName());
        if (! $permission || ! $this->permissionExists($permission) || ! $user->hasPermission($permission)) {
            abort(403);
        }
        return $next($request);
    }

private function getPermission(?string $routeName): ?string
{
    if (!$routeName) {
        return null;
    }

    $parts = explode('.', $routeName);

    if (count($parts) != 2) {
        return null;
    }

    $resource = str_replace('-', '_', $parts[0]);

    $actions = [
        'index' => 'view',
        'show' => 'view',
        'create' => 'create',
        'store' => 'create',
        'edit' => 'update',
        'update' => 'update',
        'destroy' => 'delete',
        'pdf' => 'view',
    ];

    if (!isset($actions[$parts[1]])) {
        return null;
    }

    return $resource . '.' . $actions[$parts[1]];
}

private function permissionExists(string $permission): bool
{
    foreach (Permissions::ALL as $group) {
        if (in_array($permission, $group)) {
            return true;
        }
    }

    return false;
}

}
