<?php

declare(strict_types=1);

namespace App\Tests\Api\Account;

use ApiPlatform\Test\ApiTestCase;
use ApiPlatform\Test\Client;
use App\Infrastructure\Security\Totp\Rfc6238OneTimePassword;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\AccountFactory;

/**
 * Two-factor authentication (issue #95): activation, sign-in in two steps, single use of the
 * codes, deactivation and reset by a platform administrator.
 */
final class SecondFactorApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testActivationThenSignInInTwoStepsWithSingleUseCodes(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'lea@adess.test');

        $client->request('POST', '/api/v1/me/second-factor/activation', ['headers' => self::json(), 'json' => ['code' => '123456']]);
        self::assertResponseStatusCodeSame(422, 'Nothing was proposed yet.');
        $enrollment = $client->request('POST', '/api/v1/me/second-factor/proposal', ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertIsString($enrollment['secret']);
        self::assertIsString($enrollment['provisioningUri']);
        self::assertStringStartsWith('otpauth://totp/', $enrollment['provisioningUri']);
        $key = Rfc6238OneTimePassword::base32Decode($enrollment['secret']);
        $step = intdiv(time(), 30);

        $client->request('POST', '/api/v1/me/second-factor/activation', ['headers' => self::json(), 'json' => ['code' => '000000']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', '/api/v1/me/second-factor/activation', ['headers' => self::json(), 'json' => []]);
        self::assertResponseStatusCodeSame(422);
        $codes = $client->request('POST', '/api/v1/me/second-factor/activation', ['headers' => self::json(), 'json' => ['code' => Rfc6238OneTimePassword::code($key, $step)]])->toArray()['recoveryCodes'];
        self::assertResponseStatusCodeSame(200);
        self::assertIsArray($codes);
        self::assertCount(8, $codes);
        self::assertIsString($codes[0]);
        self::assertIsString($codes[1]);
        self::assertTrue($client->request('GET', '/api/v1/me', ['headers' => self::json()])->toArray()['secondFactor']);
        $client->request('POST', '/api/v1/me/second-factor/proposal', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(409, 'Already active.');

        self::signIn($client);
        $client->request('GET', '/api/v1/me', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(401, 'The password alone opens nothing.');
        $client->request('POST', '/api/v1/auth/second-factor', ['headers' => self::json(), 'json' => ['code' => Rfc6238OneTimePassword::code($key, $step)]]);
        self::assertResponseStatusCodeSame(422, 'The code used for the activation cannot be replayed.');
        $client->request('POST', '/api/v1/auth/second-factor', ['headers' => self::json(), 'json' => ['code' => Rfc6238OneTimePassword::code($key, $step + 1)]]);
        self::assertResponseStatusCodeSame(200);
        self::assertSame('lea@adess.test', $client->request('GET', '/api/v1/me', ['headers' => self::json()])->toArray()['email']);

        self::signIn($client);
        $client->request('POST', '/api/v1/auth/second-factor', ['headers' => self::json(), 'json' => ['code' => $codes[0]]]);
        self::assertResponseStatusCodeSame(200, 'A recovery code replaces the application once.');
        self::signIn($client);
        $client->request('POST', '/api/v1/auth/second-factor', ['headers' => self::json(), 'json' => ['code' => $codes[0]]]);
        self::assertResponseStatusCodeSame(422, 'A recovery code is used once.');
        $client->request('POST', '/api/v1/auth/second-factor', ['headers' => self::json(), 'json' => ['code' => $codes[1]]]);
        self::assertResponseStatusCodeSame(200);

        $client->request('POST', '/api/v1/me/second-factor/deactivation', ['headers' => self::json(), 'json' => ['code' => '000000']]);
        self::assertResponseStatusCodeSame(422);
        self::assertFalse($client->request('POST', '/api/v1/me/second-factor/deactivation', ['headers' => self::json(), 'json' => ['code' => $codes[2] ?? '']])->toArray()['secondFactor']);
        self::signIn($client, secondFactor: false);
        $client->request('GET', '/api/v1/me', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(200, 'Without second factor, the password is enough again.');
    }

    public function testAPlatformAdministratorResetsTheSecondFactorOfAnotherAccount(): void
    {
        $client = static::createClient();
        $lea = self::signedInAs($client, 'lea@adess.test');
        $secret = $client->request('POST', '/api/v1/me/second-factor/proposal', ['headers' => self::json()])->toArray()['secret'];
        self::assertIsString($secret);
        $client->request('POST', '/api/v1/me/second-factor/activation', ['headers' => self::json(), 'json' => ['code' => Rfc6238OneTimePassword::code(Rfc6238OneTimePassword::base32Decode($secret), intdiv(time(), 30))]]);
        self::assertResponseStatusCodeSame(200);
        $sessionOfLea = self::accounts()->securityUser('lea@adess.test');

        $client->request('POST', '/api/v1/accounts/0198a3a0-0000-7000-8000-000000000000/second-factor/reset', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);

        $admin = self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        $client->request('POST', "/api/v1/accounts/{$admin}/second-factor/reset", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403, 'Nobody resets their own second factor.');
        $client->request('POST', '/api/v1/accounts/0198a3a0-0000-7000-8000-000000000000/second-factor/reset', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
        self::assertFalse($client->request('POST', "/api/v1/accounts/{$lea}/second-factor/reset", ['headers' => self::json()])->toArray()['secondFactor']);
        self::assertResponseStatusCodeSame(200);
        $client->request('POST', "/api/v1/accounts/{$lea}/second-factor/reset", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422, 'Nothing left to reset.');
        $history = $client->request('GET', "/api/v1/accounts/{$lea}/decisions", ['headers' => self::json()])->toArray();
        self::assertIsArray($history[0] ?? null);
        self::assertSame('second_factor_reset', $history[0]['kind'] ?? null);

        $client->loginUser($sessionOfLea);
        $client->request('GET', '/api/v1/me', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(401, 'The sessions of the account are closed by the reset.');
    }

    private static function signIn(Client $client, bool $secondFactor = true): void
    {
        $client->getCookieJar()->clear();
        $answer = $client->request('POST', '/api/v1/auth/login', ['json' => ['username' => 'lea@adess.test', 'password' => AccountFactory::PASSWORD]])->toArray();
        self::assertResponseIsSuccessful();
        self::assertSame($secondFactor, $answer['secondFactorRequired'] ?? null);
    }
}
