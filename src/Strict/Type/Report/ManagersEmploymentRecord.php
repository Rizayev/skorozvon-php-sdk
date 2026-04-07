<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type\Report;

use Skorozvon\Strict\Support\Decoder;

final readonly class ManagersEmploymentRecord
{
    /** @var array<string, int> */
    public array $statuses;

    /**
     * @param array<string, int> $statuses
     */
    public function __construct(
        public ?string $date,
        public ?int $userId,
        public ?string $fullName,
        public ?string $email,
        array $statuses,
        public ?int $inSeconds,
        public ?string $inHours,
        public ?string $occ,
    ) {
        $this->statuses = $statuses;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $statusesRaw = isset($data['statuses']) && is_array($data['statuses']) ? $data['statuses'] : [];
        $statuses = [];
        foreach ($statusesRaw as $name => $value) {
            if (is_string($name) && (is_int($value) || is_numeric($value))) {
                $statuses[$name] = (int) $value;
            }
        }

        $performance = isset($data['performance']) && is_array($data['performance']) ? $data['performance'] : [];

        return new self(
            date: Decoder::optionalString($data, 'date'),
            userId: Decoder::optionalInt($data, 'user_id'),
            fullName: Decoder::optionalString($data, 'full_name'),
            email: Decoder::optionalString($data, 'email'),
            statuses: $statuses,
            inSeconds: Decoder::optionalInt($performance, 'in_seconds'),
            inHours: Decoder::optionalString($performance, 'in_hours'),
            occ: Decoder::optionalString($performance, 'occ'),
        );
    }
}
