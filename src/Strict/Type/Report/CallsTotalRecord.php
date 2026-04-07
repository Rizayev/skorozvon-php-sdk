<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type\Report;

use Skorozvon\Strict\Support\Decoder;

final readonly class CallsTotalRecord
{
    /** @var list<string> */
    public array $leadPhones;

    /** @var list<string> */
    public array $leadEmails;

    /**
     * @param list<string> $leadPhones
     * @param list<string> $leadEmails
     */
    public function __construct(
        public int $id,
        public ?string $startedAt,
        public ?string $region,
        public ?string $phone,
        public ?string $callType,
        public ?string $callTypeCode,
        public ?int $duration,
        public ?string $recordingUrl,
        public ?string $source,
        public ?int $waitingTime,
        public ?int $waitingOnLineTime,
        public ?string $terminator,
        public ?float $cost,
        public ?int $userId,
        public ?string $userName,
        public ?int $organizationId,
        public ?string $organizationName,
        public ?int $leadId,
        public ?string $leadName,
        public ?int $scenarioId,
        public ?string $scenarioName,
        public ?int $scenarioResultGroupId,
        public ?string $scenarioResultGroupName,
        public ?int $callProjectId,
        public ?string $callProjectTitle,
        public ?string $transferInitiator,
        public ?int $transferInitiatorId,
        public ?string $externalAccessId,
        public ?string $reason,
        array $leadPhones = [],
        array $leadEmails = [],
    ) {
        $this->leadPhones = $leadPhones;
        $this->leadEmails = $leadEmails;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $user = isset($data['user']) && is_array($data['user']) ? $data['user'] : [];
        $organization = isset($data['organization']) && is_array($data['organization']) ? $data['organization'] : [];
        $lead = isset($data['lead']) && is_array($data['lead']) ? $data['lead'] : [];
        $scenario = isset($data['scenario']) && is_array($data['scenario']) ? $data['scenario'] : [];
        $group = isset($data['scenario_result_group']) && is_array($data['scenario_result_group']) ? $data['scenario_result_group'] : [];
        $project = isset($data['call_project']) && is_array($data['call_project']) ? $data['call_project'] : [];

        return new self(
            id: Decoder::requireInt($data, 'id', 'report.calls_total_record'),
            startedAt: Decoder::optionalString($data, 'started_at'),
            region: Decoder::optionalString($data, 'region'),
            phone: Decoder::optionalString($data, 'phone'),
            callType: Decoder::optionalString($data, 'call_type'),
            callTypeCode: Decoder::optionalString($data, 'call_type_code'),
            duration: Decoder::optionalInt($data, 'duration'),
            recordingUrl: Decoder::optionalString($data, 'recording_url'),
            source: Decoder::optionalString($data, 'source'),
            waitingTime: Decoder::optionalInt($data, 'waiting_time'),
            waitingOnLineTime: Decoder::optionalInt($data, 'waiting_on_line_time'),
            terminator: Decoder::optionalString($data, 'terminator'),
            cost: Decoder::optionalFloat($data, 'cost'),
            userId: Decoder::optionalInt($user, 'id'),
            userName: Decoder::optionalString($user, 'name'),
            organizationId: Decoder::optionalInt($organization, 'id'),
            organizationName: Decoder::optionalString($organization, 'name'),
            leadId: Decoder::optionalInt($lead, 'id'),
            leadName: Decoder::optionalString($lead, 'name'),
            scenarioId: Decoder::optionalInt($scenario, 'id'),
            scenarioName: Decoder::optionalString($scenario, 'name'),
            scenarioResultGroupId: Decoder::optionalInt($group, 'id'),
            scenarioResultGroupName: Decoder::optionalString($group, 'name'),
            callProjectId: Decoder::optionalInt($project, 'id'),
            callProjectTitle: Decoder::optionalString($project, 'title'),
            transferInitiator: Decoder::optionalString($data, 'transfer_initiator'),
            transferInitiatorId: Decoder::optionalInt($data, 'transfer_initiator_id'),
            externalAccessId: Decoder::optionalString($data, 'external_access_id'),
            reason: Decoder::optionalString($data, 'reason'),
            leadPhones: Decoder::optionalStringList($lead, 'phones'),
            leadEmails: Decoder::optionalStringList($lead, 'emails'),
        );
    }
}
