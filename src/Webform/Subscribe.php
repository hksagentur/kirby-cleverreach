<?php

namespace Hks\CleverReach\Webform;

use Closure;
use Exception;
use Hks\CleverReach\Newsletter;
use Kirby\Toolkit\V;
use Webform\Action\Action;
use Webform\Form\FormSubmission;

class Subscribe extends Action
{
    protected string|Closure|null $email = null;
    protected string|Closure|null $emailField = 'email';

    protected array|Closure $groupAttributes = [];
    protected array|Closure $globalAttributes = [];

    public function __construct(
        protected ?int $groupId = null,
        protected ?string $flowId = null,
    ) {
    }

    public static function create(?int $groupId = null, ?string $flowId = null): static
    {
        return new static($groupId, $flowId);
    }

    public static function handle(FormSubmission $submission, mixed ...$arguments): mixed
    {
        return static::create(...$arguments)->execute($submission);
    }

    public function email(string|Closure $address): static
    {
        $this->email = $address;

        return $this;
    }

    public function emailField(string|Closure $name): static
    {
        $this->emailField = $name;

        return $this;
    }

    /** @param array<string, mixed>|Closure(FormSubmission): array<string, mixed> $attributes */
    public function groupAttributes(array|Closure $attributes): static
    {
        $this->groupAttributes = $attributes;

        return $this;
    }

    /** @param array<string, mixed>|Closure(FormSubmission): array<string, mixed> $attributes */
    public function globalAttributes(array|Closure $attributes): static
    {
        $this->globalAttributes = $attributes;

        return $this;
    }

    public function execute(FormSubmission $submission): mixed
    {
        $email = match (true) {
            isset($this->email) => $this->evaluate($this->email, ['submission' => $submission]),
            isset($this->emailField) => $submission->get($this->evaluate($this->emailField, ['submission' => $submission])),
            default => null,
        };

        if (! is_string($email) || ! V::email(trim($email))) {
            return false;
        }

        $arguments = $this->apply('cleverreach:before', [
            'arguments' => [
                'email' => $email,
                'groupAttributes' => (array) $this->evaluate($this->groupAttributes, ['submission' => $submission]),
                'globalAttributes' => (array) $this->evaluate($this->globalAttributes, ['submission' => $submission]),
            ],
        ], 'arguments');

        $newsletter = Newsletter::fromOptions(
            groupId: $this->groupId,
            flowId: $this->flowId,
        );

        try {
            $status = $newsletter->subscribe(...$arguments);
        } catch (Exception $exception) {
            $this->dispatch('cleverreach:error', [
                'exception' => $exception,
            ]);

            return false;
        }

        $this->dispatch('cleverreach:after', [
            'status' => $status,
        ]);

        return true;
    }
}
