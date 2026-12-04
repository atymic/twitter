<?php

declare(strict_types=1);

namespace Atymic\Twitter\Tests\Unit\Concern;

use Atymic\Twitter\Contract\Querier;

/**
 * Hosts a concern under test and provides the querier it needs. PHPUnit 12 removed getMockForTrait(),
 * so the tests use a small class that uses the trait instead.
 */
abstract class QuerierHost
{
    public function __construct(private readonly Querier $querier)
    {
    }

    public function getQuerier(): Querier
    {
        return $this->querier;
    }
}
