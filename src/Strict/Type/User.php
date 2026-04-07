<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Strict\Support\Decoder;

final readonly class User
{
    /** @var list<array{id:int,title:string}> */
    public array $phoneUserGroups;

    /**
     * @param list<array{id:int,title:string}> $phoneUserGroups
     */
    public function __construct(
        public int $id,
        public ?int $accountId,
        public ?string $email,
        public ?string $name,
        public ?string $role,
        public ?string $signature,
        public ?bool $locked,
        public ?string $timeZone,
        public ?string $shortNumber,
        public ?string $contactEmail,
        public ?string $contactPhone,
        public ?string $uuid,
        array $phoneUserGroups = [],
    ) {
        $this->phoneUserGroups = $phoneUserGroups;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $groups = [];
        if (isset($data['phone_user_groups']) && is_array($data['phone_user_groups'])) {
            foreach ($data['phone_user_groups'] as $group) {
                if (!is_array($group)) {
                    continue;
                }
                $groups[] = [
                    'id' => Decoder::optionalInt($group, 'id') ?? 0,
                    'title' => Decoder::optionalString($group, 'title') ?? '',
                ];
            }
        }

        return new self(
            id: Decoder::requireInt($data, 'id', 'user'),
            accountId: Decoder::optionalInt($data, 'account_id'),
            email: Decoder::optionalString($data, 'email'),
            name: Decoder::optionalString($data, 'name'),
            role: Decoder::optionalString($data, 'role'),
            signature: Decoder::optionalString($data, 'signature'),
            locked: Decoder::optionalBool($data, 'locked'),
            timeZone: Decoder::optionalString($data, 'time_zone'),
            shortNumber: Decoder::optionalString($data, 'short_number'),
            contactEmail: Decoder::optionalString($data, 'contact_email'),
            contactPhone: Decoder::optionalString($data, 'contact_phone'),
            uuid: Decoder::optionalString($data, 'uuid'),
            phoneUserGroups: $groups,
        );
    }
}
