<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type\Report;

final readonly class RecordsExportResult
{
    /** @var list<string> */
    public array $urls;

    /**
     * @param list<string> $urls
     */
    public function __construct(array $urls)
    {
        $this->urls = $urls;
    }
}
