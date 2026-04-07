<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Strict\Support\Decoder;

final readonly class CallProjectStatistic
{
    public function __construct(
        public int $id,
        public ?string $title,
        public ?string $state,
        public ?int $casesCount,
        public ?int $completedCasesCount,
        public ?int $failedCasesCount,
        public ?int $callsCount,
        public ?int $usersCount,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Decoder::requireInt($data, 'id', 'call_project_statistic'),
            title: Decoder::optionalString($data, 'title'),
            state: Decoder::optionalString($data, 'state'),
            casesCount: Decoder::optionalInt($data, 'cases_count'),
            completedCasesCount: Decoder::optionalInt($data, 'completed_cases_count'),
            failedCasesCount: Decoder::optionalInt($data, 'failed_cases_count'),
            callsCount: Decoder::optionalInt($data, 'calls_count'),
            usersCount: Decoder::optionalInt($data, 'users_count'),
        );
    }
}
