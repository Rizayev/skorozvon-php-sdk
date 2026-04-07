<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Strict\Support\Decoder;

final readonly class CallRecord
{
    public function __construct(
        public int $id,
        public ?int $leadId,
        public ?int $userId,
        public ?int $duration,
        public ?string $direction,
        public ?string $callType,
        public ?string $startedAt,
        public ?string $connectedAt,
        public ?string $endedAt,
        public ?string $recordingUrl,
        public ?int $callProjectId,
        public ?string $callProjectTitle,
        public ?string $reason,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Decoder::requireInt($data, 'id', 'call'),
            leadId: Decoder::optionalInt($data, 'lead_id'),
            userId: Decoder::optionalInt($data, 'user_id'),
            duration: Decoder::optionalInt($data, 'duration'),
            direction: Decoder::optionalString($data, 'direction'),
            callType: Decoder::optionalString($data, 'call_type'),
            startedAt: Decoder::optionalString($data, 'started_at'),
            connectedAt: Decoder::optionalString($data, 'connected_at'),
            endedAt: Decoder::optionalString($data, 'ended_at'),
            recordingUrl: Decoder::optionalString($data, 'recording_url'),
            callProjectId: Decoder::optionalInt($data, 'call_project_id'),
            callProjectTitle: Decoder::optionalString($data, 'call_project_title'),
            reason: Decoder::optionalString($data, 'reason'),
        );
    }
}
