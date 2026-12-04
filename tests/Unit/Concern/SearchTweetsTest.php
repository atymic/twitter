<?php
/**
 * @noinspection PhpParamsInspection
 */

declare(strict_types=1);

namespace Atymic\Twitter\Tests\Unit\Concern;

use Atymic\Twitter\Concern\SearchTweets;
use Atymic\Twitter\Contract\Querier;
use Exception;
use Prophecy\Argument;

final class SearchTweetsTest extends ConcernTestCase
{
    /**
     * @throws Exception
     */
    public function testSearchRecent(): void
    {
        $query = 'cars';
        $params = self::ARBITRARY_PARAMS;

        $this->querier->get(
            'tweets/search/recent',
            Argument::that(
                fn (array $argument) => $argument['query'] === $query
            )
        )
            ->shouldBeCalledTimes(1);

        $this->subject->searchRecent($query, $params);
    }

    /**
     * @throws Exception
     */
    public function testSearchAll(): void
    {
        $query = 'cars';
        $params = self::ARBITRARY_PARAMS;

        $this->querier->get(
            'tweets/search/all',
            Argument::that(
                fn (array $argument) => $argument['query'] === $query
            )
        )
            ->shouldBeCalledTimes(1);

        $this->subject->searchAll($query, $params);
    }

    protected function createSubject(Querier $querier): object
    {
        return new class ($querier) extends QuerierHost {
            use SearchTweets;
        };
    }
}
