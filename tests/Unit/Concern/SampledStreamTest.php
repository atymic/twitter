<?php
/**
 * @noinspection PhpParamsInspection
 */

declare(strict_types=1);

namespace Atymic\Twitter\Tests\Unit\Concern;

use Atymic\Twitter\Concern\SampledStream;
use Atymic\Twitter\Contract\Querier;
use Exception;

final class SampledStreamTest extends ConcernTestCase
{
    /**
     * @throws Exception
     */
    public function testSampledStream(): void
    {
        $onTweet = fn () => true;
        $params = [];

        $this->querier->getStream('tweets/sample/stream', $onTweet, $params)
            ->shouldBeCalledTimes(1);

        $this->subject->getSampledStream($onTweet, $params);
    }

    protected function createSubject(Querier $querier): object
    {
        return new class ($querier) extends QuerierHost {
            use SampledStream;
        };
    }
}
