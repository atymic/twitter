<?php

declare(strict_types=1);

namespace Atymic\Twitter\Tests\Unit\Concern;

use Atymic\Twitter\Contract\Querier;
use Atymic\Twitter\Tests\Unit\AccessorTestCase;
use Exception;

abstract class ConcernTestCase extends AccessorTestCase
{
    protected object $subject;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->createSubject($this->querier->reveal());
    }

    /**
     * An object that uses the concern under test, usually an anonymous class extending QuerierHost.
     */
    abstract protected function createSubject(Querier $querier): object;
}
