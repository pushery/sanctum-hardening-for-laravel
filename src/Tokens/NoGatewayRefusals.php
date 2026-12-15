<?php

declare(strict_types=1);

namespace Pushery\SanctumHardening\Tokens;

/** The default: the application counts no refusals of a gateway, so the screen of tokens shows none. */
final class NoGatewayRefusals implements ResolvesGatewayRefusals
{
    public function refusalsOf(array $keyIds): array
    {
        return [];
    }
}
