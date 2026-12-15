<?php

declare(strict_types=1);

namespace Pushery\SanctumHardening\Tokens;

use InvalidArgumentException;

/**
 * The requests a gateway in front of the API refused for one key over the last hours the application
 * counted, by the reason of each refusal. The screen of tokens lists them under the key's token.
 */
final readonly class GatewayRefusals
{
    /**
     * The counts above zero, by the value of their GatewayRefusal.
     *
     * @var array<string, int>
     */
    private array $counts;

    /**
     * @param  int  $hours  the hours the counts cover, up to now: 24 for the last day
     * @param  array<array-key, int>  $counts  the refused requests by outcome, as `['rate_limited' => 40]`. A count
     *                                         under an outcome no GatewayRefusal names, `forwarded` for instance, is
     *                                         left out, and so is a count of zero.
     */
    public function __construct(public int $hours, array $counts)
    {
        if ($hours < 1) {
            throw new InvalidArgumentException("Refusals are counted over 1 hour or more, not {$hours}.");
        }

        $kept = [];

        foreach (GatewayRefusal::cases() as $refusal) {
            $count = $counts[$refusal->value] ?? 0;

            if ($count < 0) {
                throw new InvalidArgumentException("The count of {$refusal->value} is {$count}, and a count is 0 or more.");
            }

            if ($count > 0) {
                $kept[$refusal->value] = $count;
            }
        }

        $this->counts = $kept;
    }

    /** The requests refused for the reason, 0 where none was. */
    public function of(GatewayRefusal $refusal): int
    {
        return $this->counts[$refusal->value] ?? 0;
    }

    /** Whether the gateway refused any request of the key. */
    public function any(): bool
    {
        return $this->counts !== [];
    }
}
