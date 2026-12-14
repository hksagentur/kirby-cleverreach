<?php

namespace Hks\CleverReach\Resource;

use Hks\CleverReach\Data\Receiver;
use Hks\CleverReach\Exception\NotFoundException;

class Receivers extends Resource
{
    public function find(int $groupId, string $email): ?Receiver
    {
        try {
            $data = $this->connector->get($this->path('v3', 'groups', $groupId, 'receivers', $email));
        } catch (NotFoundException) {
            return null;
        }

        return $this->asReceiver($data);
    }

    /** @param array<string, mixed> $data */
    public function create(int $groupId, array $data): ?Receiver
    {
        return $this->asReceiver($this->connector->post($this->path('v3', 'groups', $groupId, 'receivers'), $data));
    }

    /** @param array<string, mixed> $data */
    public function update(int $groupId, string $email, array $data): ?Receiver
    {
        return $this->asReceiver($this->connector->put($this->path('v3', 'groups', $groupId, 'receivers', $email), $data));
    }

    /**
     * Create a receiver from a response.
     *
     * CleverReach answers some lookups with a list of one receiver, and an empty one
     * when none matches.
     */
    protected function asReceiver(mixed $data): ?Receiver
    {
        if (is_array($data) && array_is_list($data)) {
            $data = $data[0] ?? null;
        }

        return is_array($data) && $data !== [] ? Receiver::fromArray($data) : null;
    }
}
