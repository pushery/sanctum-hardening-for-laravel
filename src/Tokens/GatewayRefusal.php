<?php

declare(strict_types=1);

namespace Pushery\SanctumHardening\Tokens;

/**
 * Why a gateway in front of the API refused a request before it reached Laravel, named as the
 * gateway of pushery/frontline-api-for-laravel counts the outcome of a request. The screen of tokens
 * lists the refusals of each token in the order of these cases.
 */
enum GatewayRefusal: string
{
    /** The request carried no valid key. */
    case Unauthenticated = 'unauthenticated';

    /** The key lacks the ability the route requires, or its rules do not let it call the route or call from the address. */
    case Forbidden = 'forbidden';

    /** The request came at a limit, the key's for the route among them. */
    case RateLimited = 'rate_limited';

    /** The backend was at its capacity. */
    case Overloaded = 'overloaded';

    /** The service was unavailable. */
    case Unavailable = 'unavailable';

    /** An operator had blocked the route. */
    case Blocked = 'blocked';

    /** The request named a route the API does not serve. */
    case UnknownRoute = 'unknown_route';

    /** The request was malformed, too large, or too slow to arrive. */
    case Malformed = 'malformed';
}
