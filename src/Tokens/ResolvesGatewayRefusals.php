<?php

declare(strict_types=1);

namespace Pushery\SanctumHardening\Tokens;

/**
 * The requests a gateway in front of the API refused, given by the application for each key: from the
 * counts its gateway reports, for instance. A refused request never reaches Laravel, so the package's
 * own record of a token's latest requests holds none of them. The screen of tokens asks once for the
 * keys of the tokens it lists and shows the counts under each token's latest requests.
 */
interface ResolvesGatewayRefusals
{
    /**
     * The refusals of each of the given keys, by the identifier inside the key, the one KeyIds records
     * for its token. A key the answer leaves out shows no refusals.
     *
     * @param  list<string>  $keyIds
     * @return array<array-key, GatewayRefusals>
     */
    public function refusalsOf(array $keyIds): array;
}
