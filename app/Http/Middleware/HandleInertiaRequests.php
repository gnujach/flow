<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     * @param \Illuminate\Http\Request $request
     * @return string|null
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Defines the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    
public function share(Request $request): array
{
    return array_merge(parent::share($request), [
        'recaptcha_site_key' => config('services.google_recaptcha.site_key'),

        // Compatibilidad con Jetstream y componentes actuales
        'auth' => function () use ($request) {
            $user = $request->user();

            return [
                'user' => $user,
                'roles' => $user ? $user->getRoleNames() : [],
                'permissions' => $user
                    ? $user->getAllPermissions()->pluck('name')
                    : [],
            ];
        },

        // Conservamos la propiedad anterior para no romper
        // los componentes que utilizan $page.props.user
        'user' => function () use ($request) {
            return $request->user();
        },
    ]);
}

}
