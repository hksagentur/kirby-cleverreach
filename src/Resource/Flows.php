<?php

namespace Hks\CleverReach\Resource;

use Hks\CleverReach\Data\DataCollection;
use Hks\CleverReach\Data\Flow;
use Hks\CleverReach\Data\SignupRequest;

class Flows extends Resource
{
    /** @return DataCollection<Flow> */
    public function all(?string $playbook = null): DataCollection
    {
        return Flow::collect($this->connector->get($this->path('flow', 'flow'), ['playbook' => $playbook]));
    }

    public function send(string $flowId, string $email, ?SignupRequest $signup = null): void
    {
        $data = array_filter([
            'receiver_id' => $email,
            'doidata' => $signup?->toArray(),
        ]);

        $this->connector->post($this->path('flow', 'flow', $flowId, 'send'), $data);
    }
}
