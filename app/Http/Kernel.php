protected $routeMiddleware = [
    // ...
    'spam.filter' => \App\Http\Middleware\SpamFilter::class,
    'admin.auth' => \App\Http\Middleware\AdminAuth::class,
];
