<?php

declare(strict_types=1);

use Pushery\SanctumHardening\Support\EnvSwitch;

return [

    /*
    |--------------------------------------------------------------------------
    | Sanctum Hardening for Laravel
    |--------------------------------------------------------------------------
    | Configuration for the package. Published to config/sanctum-hardening.php with
    | `php artisan vendor:publish --tag=sanctum-hardening-config`.
    | Read environment values with env() here and nowhere else. Outside a config
    | file env() returns null the moment the host app caches its config, so the
    | value silently collapses to its default in production and nowhere else.
    */

    /*
    | The switch for the API. Off, SanctumHardening::routes() registers nothing, so the routes
    | of the API do not exist at all: no 403 and no 404 from a route that refuses, no route. A
    | switch is read typed, never cast: env() turns `true`, `false`, `(true)`, `(false)`,
    | `empty`, `(empty)`, `null` and `(null)` into values, in any case, and a cast to bool
    | makes `no`, `off` and ` false` true. So the spellings that switch it off and on are
    | named, trimmed and in any case. A missing line keeps the value shipped here, and so do
    | an empty one, as copying a template of a .env leaves it, and the four spellings env()
    | turns into an empty string or null. Any other spelling stops the boot with an error
    | that names the variable.
    |
    | Each route of SanctumHardening::routes() reads the switch on every request as well, so a
    | route that `php artisan route:cache` cached while the API was on answers 404 once it is
    | off. With a cached configuration the switch is read from that cache: it takes effect when
    | the configuration is cached again, and `php artisan optimize` caches the configuration
    | first and the routes after it.
    */
    'enabled' => EnvSwitch::read(env('SANCTUM_HARDENING_ENABLED'), true, 'SANCTUM_HARDENING_ENABLED'),

    /*
    |--------------------------------------------------------------------------
    | Abilities
    |--------------------------------------------------------------------------
    | Every ability a token can carry, with the label a person reads: a translation key or
    | the text itself. There is no wildcard. A token names what it may do and only narrows
    | what its user may do anyway, so granting one is safe for any user. An entry can name the
    | holders that may carry it, by morph class or class name: 'links:write' => ['label' =>
    | 'Write links', 'holders' => [App\Models\Workspace::class]].
    |
    | `reserved` names abilities only the application's own code mints, such as the token a
    | device signs in with. The self-service neither offers them nor lists or revokes a token
    | that carries one. A reserved ability needs no entry in `abilities`.
    */
    'abilities' => [
        // 'orders:read' => 'Read orders',
    ],

    'reserved' => [
        // 'device:sync',
    ],

    /*
    |--------------------------------------------------------------------------
    | Keys
    |--------------------------------------------------------------------------
    | Every token the package mints is a key of the form
    | `<product>_<environment>_<id>_<secret><checksum>`. The prefix tells a person, and a secret
    | scanner, what a key belongs to; the identifier names the key on the screen and in logs.
    |
    | `product` is 2 to 10 letters a-z. Unset, the letters of `app.name` in lower case stand in
    | for it, cut to ten, and `app` where they are fewer than two. `environment` is `live` or
    | `test`. Unset, it is `live` where `app.env` is `production` and `test` everywhere else.
    | A value a key cannot name refuses the mint with the setting named.
    */
    'keys' => [
        'product' => env('SANCTUM_HARDENING_KEY_PRODUCT'),
        'environment' => env('SANCTUM_HARDENING_KEY_ENVIRONMENT'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Minting
    |--------------------------------------------------------------------------
    | A taken-over session could otherwise issue itself a dozen long-lived tokens in seconds,
    | and they would outlive a password change. A user holds at most `max_tokens_per_user`
    | tokens that have not expired, and mints at most `per_minute` of them a minute. Where
    | the application sets a limit of its own, a plan's for instance, the lower one counts.
    | A token minted for another tokenable, a workspace for instance, counts for that one.
    |
    | A token lives for one of the `lifetimes`, in days, and never longer than
    | `max_lifetime`. A token without an expiry exists only where `allow_no_expiry` says so.
    | The self-service mints only behind a password confirmed within `password_timeout`
    | seconds, or Laravel's `auth.password_timeout` where it is null, read the way
    | `password.confirm` reads it: 0 or an empty value there means three hours.
    |
    | A token is limited to at most `max_networks_per_token` addresses and networks, at its
    | mint and in restrict() of TokenNetworks. Every request with a limited token reads its
    | whole list and checks the address against each entry, so the list is held short.
    */
    'minting' => [
        'max_tokens_per_user' => is_numeric($cap = env('SANCTUM_HARDENING_MAX_TOKENS_PER_USER')) && (int) $cap >= 1
            ? (int) $cap
            : 20,
        'per_minute' => is_numeric($perMinute = env('SANCTUM_HARDENING_MINT_PER_MINUTE')) && (int) $perMinute >= 1
            ? (int) $perMinute
            : 5,
        'lifetimes' => [30, 90, 365],
        'default_lifetime' => is_numeric($defaultLifetime = env('SANCTUM_HARDENING_DEFAULT_LIFETIME')) && (int) $defaultLifetime >= 1
            ? (int) $defaultLifetime
            : 90,
        'max_lifetime' => is_numeric($maxLifetime = env('SANCTUM_HARDENING_MAX_LIFETIME')) && (int) $maxLifetime >= 1
            ? (int) $maxLifetime
            : 365,
        // Loosens a mint, so only an explicit yes turns it on, and a typo stops the boot instead of passing for one.
        'allow_no_expiry' => EnvSwitch::read(env('SANCTUM_HARDENING_ALLOW_NO_EXPIRY'), false, 'SANCTUM_HARDENING_ALLOW_NO_EXPIRY'),
        // Zero asks for the password before every mint: a confirmation covers the one mint made
        // within five minutes of it, and that mint spends it.
        'password_timeout' => is_numeric($passwordTimeout = env('SANCTUM_HARDENING_PASSWORD_TIMEOUT')) && (int) $passwordTimeout >= 0
            ? (int) $passwordTimeout
            : null,
        'max_networks_per_token' => is_numeric($maxNetworks = env('SANCTUM_HARDENING_MAX_NETWORKS_PER_TOKEN')) && (int) $maxNetworks >= 1
            ? (int) $maxNetworks
            : 50,
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    | `state_store` names the cache store that holds the lock of a mint and the mark of the
    | confirmation a mint spent where `minting.password_timeout` is 0. Null or an empty name
    | keeps both in the default store, which `cache:clear` and `optimize:clear` flush, and a
    | confirmation given less than five minutes before such a flush covers one more mint.
    | Name a store that keeps its keys, with a table, a Redis database or a directory no
    | other store uses, since a flush empties whatever a store shares.
    */
    'cache' => [
        'state_store' => env('SANCTUM_HARDENING_STATE_STORE'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Tokens of another tokenable
    |--------------------------------------------------------------------------
    | A token can belong to another model than the signed-in user, a workspace for instance.
    | PersonalTokens mints, lists and revokes such a token under the rules above only where
    | the application's Gate allows this ability for the signed-in user, with the tokenable
    | as its argument, so a policy of the tokenable's model answers `manage-tokens` in its
    | method `manageTokens()`. Where the application defines neither, the package refuses.
    */
    'tokenable_ability' => 'manage-tokens',

    /*
    |--------------------------------------------------------------------------
    | Session guards
    |--------------------------------------------------------------------------
    | Sanctum asks the guards in `sanctum.guard` for a signed-in user before it reads a bearer
    | token, and its own default is `web`. On a route without a session, as in the `api` group,
    | the web guard takes a raw remember cookie for a login, so whoever can read a user's row,
    | its `remember_token` and its password hash, reaches the API with every ability and without
    | the application key. The
    | package sets `sanctum.guard` to this list, and a `guard` in `config/sanctum.php` has no
    | effect. Empty, only a bearer token signs in. Name a guard, `['web']` for one, where a
    | single-page client signs in over the session through Sanctum's `statefulApi()`.
    */
    'session_guards' => [],

    /*
    |--------------------------------------------------------------------------
    | Throttling
    |--------------------------------------------------------------------------
    | The named limiter the API's routes run behind, in two stages: each token on its own,
    | and each user over all of their tokens. Without the second, a user gets past every
    | limit of a token by minting another one. A request over either answers `429` with
    | `Retry-After`: as the JSON:API error `rate_limited` where pushery/http-api-for-laravel
    | answers the errors of the request, and as a problem document everywhere else. A write
    | the holder's tier allows none of is a problem document either way, since `rate_limited`
    | names a wait and waiting lets no write through.
    |
    | A burst lets a holder that was quiet send more at once than its rate a minute: with
    | `per_token` 300 and `burst_per_token` 600, a token sends up to 600 in a window of two
    | minutes, 300 a minute on average. Unset, or no larger than the rate, the window is the
    | minute. The user's limit has to hold a token's burst, or it refuses first.
    */
    'throttle' => [
        'limiter' => 'sanctum-hardening',
        'per_token' => is_numeric($perToken = env('SANCTUM_HARDENING_PER_TOKEN')) && (int) $perToken >= 1
            ? (int) $perToken
            : 60,
        'per_user' => is_numeric($perUser = env('SANCTUM_HARDENING_PER_USER')) && (int) $perUser >= 1
            ? (int) $perUser
            : 120,
        'burst_per_token' => is_numeric($burstPerToken = env('SANCTUM_HARDENING_BURST_PER_TOKEN')) && (int) $burstPerToken >= 1
            ? (int) $burstPerToken
            : null,
        'burst_per_user' => is_numeric($burstPerUser = env('SANCTUM_HARDENING_BURST_PER_USER')) && (int) $burstPerUser >= 1
            ? (int) $burstPerUser
            : null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Last use
    |--------------------------------------------------------------------------
    | Sanctum writes `last_used_at` on every request a token makes, so a busy token turns
    | each request into a write on the same row. The package lets that write through once
    | every `every` seconds.
    */
    'last_used_at' => [
        'every' => 60,
    ],

    /*
    |--------------------------------------------------------------------------
    | Revocations
    |--------------------------------------------------------------------------
    | A revoked token keeps its row, expired from the moment it was revoked, with a record of who
    | revoked it and when. `sanctum-hardening:prune-revocations` deletes both once `keep_days`
    | days have passed; schedule it daily.
    */
    'revocations' => [
        'keep_days' => is_numeric($revocationDays = env('SANCTUM_HARDENING_REVOCATIONS_KEEP_DAYS')) && (int) $revocationDays >= 1
            ? (int) $revocationDays
            : 90,
    ],

    /*
    |--------------------------------------------------------------------------
    | Rotation
    |--------------------------------------------------------------------------
    | A rotation mints a token's successor with the old token's name, abilities, networks and
    | lifetime, and ends the old token `overlap_hours` hours later, so whatever still calls with
    | the old key has that long to take the new one. The expiry alert names the end before it
    | comes, as it does for any token about to expire.
    |
    | `overlaps` lists other overlaps, in hours, the self-service screen offers for a rotation,
    | [1, 24, 168] for an hour, a day or a week. The screen then offers them beside
    | `overlap_hours`, which stays preselected for every rotation, and refuses an overlap it did
    | not offer. Empty, the screen rotates with `overlap_hours` alone.
    */
    'rotation' => [
        'overlap_hours' => is_numeric($overlapHours = env('SANCTUM_HARDENING_ROTATION_OVERLAP_HOURS')) && (int) $overlapHours >= 1
            ? (int) $overlapHours
            : 24,
        'overlaps' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Usage
    |--------------------------------------------------------------------------
    | Every request a token makes through SanctumHardening::routes() is recorded with its route,
    | method and status, at most once every `every` seconds for the same ones, and kept for
    | `keep_days` days. `sanctum-hardening:prune-uses` deletes the older ones; schedule it daily.
    */
    'usage' => [
        'every' => 60,
        'keep_days' => is_numeric($usageDays = env('SANCTUM_HARDENING_USAGE_KEEP_DAYS')) && (int) $usageDays >= 1
            ? (int) $usageDays
            : 30,
    ],

    /*
    |--------------------------------------------------------------------------
    | Alerts
    |--------------------------------------------------------------------------
    | `sanctum-hardening:send-alerts` mails the holder of a token `expiring.days` days before it
    | expires, and once no request has used it for `inactive.days` days, a token never used counted
    | from its creation. Each mail goes out once for the same expiry and the same last use, and
    | `enabled` switches either off. Every mail links to `link`: the route name or the address of
    | the page that carries the screen, where the holder revokes the token. A token without such a
    | page gets no mail, and the command fails until one is named. Schedule it daily.
    */
    'alerts' => [
        'link' => null,
        'expiring' => [
            'enabled' => true,
            'days' => is_numeric($expiringDays = env('SANCTUM_HARDENING_ALERT_EXPIRING_DAYS')) && (int) $expiringDays >= 1
                ? (int) $expiringDays
                : 7,
        ],
        'inactive' => [
            'enabled' => true,
            'days' => is_numeric($inactiveDays = env('SANCTUM_HARDENING_ALERT_INACTIVE_DAYS')) && (int) $inactiveDays >= 1
                ? (int) $inactiveDays
                : 90,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Screen
    |--------------------------------------------------------------------------
    | The view set of the self-service screen, <livewire:sanctum-hardening.tokens />:
    | `wirekit`, `plain`, or `auto` for WireKit where pushery/wirekit 2.67.0 or later is installed.
    |
    | `endpoint` is the address the screen's quickstart sends a request to. Null names the
    | routes' prefix on the host of the page; an API that answers on a host of its own, such
    | as https://api.example.com/api, is named here.
    */
    'ui' => [
        'variant' => 'auto',
        'endpoint' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Routes
    |--------------------------------------------------------------------------
    | What SanctumHardening::routes() puts around the routes it registers. The throttle of the
    | limiter above comes last on its own, so a renamed limiter needs no second change here.
    | `middleware` takes a list or one middleware as a string; a setting that names none keeps
    | `api` and `auth:sanctum`.
    |
    | These values fit a call outside Laravel's `api` group, in the `then` callback of
    | withRouting() in bootstrap/app.php. Laravel loads routes/api.php under the prefix and
    | the middleware `api` already, so a call there takes `prefix` '' and `middleware`
    | ['auth:sanctum'], and names the address of the API in `ui.endpoint` above.
    */
    'routes' => [
        'prefix' => 'api',
        'middleware' => ['api', 'auth:sanctum'],
    ],

];
