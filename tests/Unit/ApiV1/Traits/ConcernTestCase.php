<?php

declare(strict_types=1);

namespace Atymic\Twitter\Tests\Unit\ApiV1\Traits;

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

        $this->subject = $this->createSubject();
    }

    /**
     * An object that uses the trait under test, usually an anonymous class.
     */
    abstract protected function createSubject(): object;
}
