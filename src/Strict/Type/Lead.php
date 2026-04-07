<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Strict\Support\Decoder;

final readonly class Lead
{
    /** @var list<string> */
    public array $phones;

    /** @var list<string> */
    public array $emails;

    /** @var list<string> */
    public array $tags;

    /** @var array<string, mixed> */
    public array $customFields;

    /**
     * @param list<string> $phones
     * @param list<string> $emails
     * @param list<string> $tags
     * @param array<string, mixed> $customFields
     */
    public function __construct(
        public ?int $id,
        public ?string $name,
        public ?string $type,
        array $phones = [],
        array $emails = [],
        array $tags = [],
        public ?string $externalId = null,
        public ?string $region = null,
        public ?string $city = null,
        public ?string $address = null,
        public ?int $priority = null,
        array $customFields = [],
    ) {
        $this->phones = $phones;
        $this->emails = $emails;
        $this->tags = $tags;
        $this->customFields = $customFields;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $customFields = [];
        if (isset($data['custom_fields']) && is_array($data['custom_fields'])) {
            $customFields = $data['custom_fields'];
        }

        return new self(
            id: Decoder::optionalInt($data, 'id'),
            name: Decoder::optionalString($data, 'name'),
            type: Decoder::optionalString($data, 'type'),
            phones: Decoder::optionalStringList($data, 'phones'),
            emails: Decoder::optionalStringList($data, 'emails'),
            tags: Decoder::optionalStringList($data, 'tags'),
            externalId: Decoder::optionalString($data, 'external_id'),
            region: Decoder::optionalString($data, 'region'),
            city: Decoder::optionalString($data, 'city'),
            address: Decoder::optionalString($data, 'address'),
            priority: Decoder::optionalInt($data, 'priority'),
            customFields: $customFields,
        );
    }
}
