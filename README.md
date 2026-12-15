# Kirby CleverReach

Subscribes visitors of a Kirby website to a CleverReach receiver list with double opt-in, through the CleverReach REST API. The website renders its own form; CleverReach stores the receivers and sends the confirmation email.

The client is a small wrapper around Kirby's `Remote` without further dependencies. It covers what a sign-up needs (receivers, attributes, flows). For more of the API, the official [`cleverreach/php-sdk`](https://github.com/cleverreach/php-sdk) is the alternative.

## Installation

```bash
composer require hksagentur/kirby-cleverreach
```

## Setup in CleverReach

1. Enable API access for the user and create an OAuth app under *Extras › REST API*. Its client ID and secret go into the options below.
2. Create the receiver list (group) and note its ID.
3. Create a flow with the playbook *subscribe* for that group and note its ID. The flow sends the double opt-in email. The older route `forms/{id}/send/activate` is deprecated since 2026-06, and accounts created since 2026-09-03 only have flows.
4. Create the attributes (data fields) the form sends. Global attributes belong to the account and keep one value per address across all groups, e.g. `Client::fromOptions()->attributes()->create('markt', AttributeType::Text)`; group attributes belong to one group (`groupId: 123`) and are passed as `groupAttributes`.

## Options

```php
// site/config/config.php
return [
    'hksagentur.cleverreach' => [
        'newsletter' => [
            'group' => 123,
            'flow' => '456',
            'source' => 'Website', // origin of new receivers, the site title by default
        ],
    ],
];
```

The app's client ID and secret come from the environment variables `CLEVERREACH_CLIENT_ID` and `CLEVERREACH_CLIENT_SECRET`, so the secret stays out of the repository. They can also be set as `credentials` with `id` and `secret`.

`api.url` (`https://rest.cleverreach.com`) and `api.timeout` (5 seconds) can be changed too.

## Authentication

The plugin signs in with the client credentials grant of the account's own app. CleverReach issues no refresh token for it, so the access token is cached in `hksagentur.cleverreach.tokens` until five minutes before it expires and then fetched again. When CleverReach rejects a token before that, the request is repeated once with a new one.

CleverReach's documentation describes the authorization code grant for apps that connect other accounts. Should the client credentials grant not be allowed for an account, another `Hks\CleverReach\Auth\TokenProvider` can be passed to `Client::fromOptions()`.

## Subscribing

```php
use Hks\CleverReach\Newsletter;
use Hks\CleverReach\SubscriptionStatus;

$status = Newsletter::fromOptions()->subscribe(
    email: 'anna@example.com',
    globalAttributes: ['markt' => 'Bremen-Findorff', 'region' => 'Bremen'],
);
```

- An address that isn't in the list yet is created inactive and gets the double opt-in email (`SubscriptionStatus::Pending`).
- An address that is in the list but inactive (never confirmed or unsubscribed) gets the new attributes and the email again.
- An address that is already active stays as it is (`SubscriptionStatus::Subscribed`), so nobody can change someone else's data or send them emails by entering their address.

The IP address, referrer and user agent of the request are sent along as evidence for the double opt-in; pass a `Hks\CleverReach\Data\SignupRequest` as `signup` to override them.

Failures throw a `Hks\CleverReach\Exception\RequestException`, or one of its subclasses `AuthenticationException` (401, 403), `ValidationException` (400), `NotFoundException` (404) and `RateLimitException` (429). They extend Kirby's `Kirby\Exception\Exception` with keys below `error.cleverreach.*`, keep CleverReach's status and response in their data (`statusCode()`, `responseBody()`) and answer with 502, or 503 for the rate limit, when they reach Kirby's error handling: the failure lies with CleverReach, not with the visitor's request. Missing options and an invalid address throw Kirby's `InvalidArgumentException`.

The resources of `Client` (`receivers()`, `flows()`, `attributes()`) return the read-only objects `Hks\CleverReach\Data\Receiver`, `Flow` and `Attribute`; a receiver's times are `DateTimeImmutable`s, null where CleverReach sends 0, and `isActive()` tells whether it confirmed and hasn't unsubscribed since.

Requests use `Kirby\Http\Remote`, so Kirby's `remote` options apply. When CleverReach can't be reached at all, `Remote` throws its plain `Exception`; the webform action reports both through `webform.cleverreach:error` before rethrowing them.

## With kirby-webform

With [`hksagentur/kirby-webform`](https://github.com/hksagentur/kirby-webform), `Hks\CleverReach\Webform\Subscribe` is an action:

```php
use Hks\CleverReach\Webform\Subscribe;
use Webform\Form\FormSubmission;

Button::create('submit')
    ->action(Subscribe::create()->globalAttributes([
        'markt' => fn (FormSubmission $submission) => $submission->get('store'),
    ]));
```

The attributes are an array or a closure that returns one, and each value may itself be a closure; all of them get the `submission` among Kirby's usual arguments. An attribute whose value is null is left out, so a closure returns null where the submission doesn't answer it. A button takes the action itself since kirby-webform 3.4.2; with older versions wrap it, `->action(fn (FormSubmission $submission) => Subscribe::create()->execute($submission))`.

`create()` takes a group and flow ID that differ from the options. The address comes from the field `email` unless `emailField()` names another; a form without one passes it with `email()`, e.g. `->email(fn (App $kirby) => $kirby->user()?->email())`. The action throws for an invalid address or a failed request, so webform shows its error message instead of the success message. Its hooks follow webform's: `webform.cleverreach:before` (filters `arguments`), `webform.cleverreach:after` (with `status`) and `webform.cleverreach:error` (with `exception`).

## License

ISC
