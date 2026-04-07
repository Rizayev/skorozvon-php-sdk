<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Strict\Support\Decoder;

final readonly class UserGroup
{
    /** @var list<User> */
    public array $users;

    /**
     * @param list<User> $users
     */
    public function __construct(
        public int $id,
        public ?int $accountId,
        public string $title,
        array $users = [],
    ) {
        $this->users = $users;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $users = [];
        if (isset($data['users']) && is_array($data['users'])) {
            foreach ($data['users'] as $item) {
                if (is_array($item)) {
                    $users[] = User::fromArray($item);
                }
            }
        }

        return new self(
            id: Decoder::requireInt($data, 'id', 'user_group'),
            accountId: Decoder::optionalInt($data, 'account_id'),
            title: Decoder::optionalString($data, 'title') ?? '',
            users: $users,
        );
    }
}
