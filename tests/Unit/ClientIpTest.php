<?php

declare(strict_types=1);

namespace DataForge\Tests\Unit;

use DataForge\Core\Request;
use DataForge\Security\ClientIp;
use PHPUnit\Framework\TestCase;

final class ClientIpTest extends TestCase
{
    public function testUsaElPrimerSaltoExternoALosProxiesDeConfianza(): void
    {
        $resolver = new ClientIp(['10.0.7.0/24', '2001:db8:12::/64']);
        $request  = Request::fromGlobals(['server' => [
            'REMOTE_ADDR'          => '2001:db8:12::1',
            'HTTP_X_FORWARDED_FOR' => '192.0.2.25, 198.51.100.2, 10.0.7.8',
        ]]);

        self::assertSame('198.51.100.2', $resolver->resolve($request));
    }

    public function testUnaConexionDirectaUsaSuDireccionDeRed(): void
    {
        $resolver = new ClientIp(['10.0.7.0/24']);
        $request  = Request::fromGlobals(['server' => [
            'REMOTE_ADDR'          => '198.51.100.2',
            'HTTP_X_FORWARDED_FOR' => '192.0.2.25',
        ]]);

        self::assertSame('198.51.100.2', $resolver->resolve($request));
    }
}
