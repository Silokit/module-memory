<?php

declare(strict_types=1);

namespace SiloKit\Memory;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the memory module: `$kit->extension('memory')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class MemoryExtension implements Extension
{
    public static function name(): string
    {
        return 'memory';
    }
}
