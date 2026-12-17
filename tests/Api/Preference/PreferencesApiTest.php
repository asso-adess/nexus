<?php

declare(strict_types=1);

namespace App\Tests\Api\Preference;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class PreferencesApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAMemberSetsTheirPreferences(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/v1/me/preferences', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(401);

        self::signedInAs($client, 'lea@adess.test');
        self::assertSame('weekly', $client->request('GET', '/api/v1/me/preferences', ['headers' => self::json()])->toArray()['digestFrequency']);

        $updated = $client->request('PUT', '/api/v1/me/preferences', ['headers' => self::json(), 'json' => ['digestFrequency' => 'daily', 'quietFrom' => 22, 'quietUntil' => 7, 'availability' => 'limited']])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame(['digestFrequency' => 'daily', 'quietFrom' => 22, 'quietUntil' => 7, 'availability' => 'limited'], $updated);

        $client->request('PUT', '/api/v1/me/preferences', ['headers' => self::json(), 'json' => ['digestFrequency' => 'daily', 'quietFrom' => 22, 'availability' => 'limited']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('PUT', '/api/v1/me/preferences', ['headers' => self::json(), 'json' => ['digestFrequency' => 'hourly']]);
        self::assertResponseStatusCodeSame(422);
    }
}
