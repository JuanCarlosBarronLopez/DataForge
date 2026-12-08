<?php

declare(strict_types=1);

namespace DataForge\Security;

use DataForge\Core\Request;

final class ClientIp
{
    /** @param list<string> $trustedProxies */
    public function __construct(private readonly array $trustedProxies = []) {}

    public function resolve(Request $request): string
    {
        $remote = $request->server('REMOTE_ADDR', '') ?? '';
        if (filter_var($remote, FILTER_VALIDATE_IP) === false) {
            return '0.0.0.0';
        }
        if (!$this->isTrustedProxy($remote)) {
            return $remote;
        }

        $forwarded = $request->header('X-Forwarded-For', '') ?? '';
        if ($forwarded === '' || strlen($forwarded) > 4096) {
            return $remote;
        }

        $client = $remote;
        // The nearest proxy appends its peer to the right of the forwarding chain.
        foreach (array_reverse(explode(',', $forwarded)) as $hop) {
            $client = trim($hop);
            if (filter_var($client, FILTER_VALIDATE_IP) === false) {
                return $remote;
            }
            if (!$this->isTrustedProxy($client)) {
                return $client;
            }
        }

        return $client;
    }

    private function isTrustedProxy(string $ip): bool
    {
        $address = inet_pton($ip);
        if ($address === false) {
            return false;
        }

        foreach ($this->trustedProxies as $trusted) {
            $parts  = explode('/', $trusted, 2);
            $base   = inet_pton($parts[0]);
            $prefix = $parts[1] ?? null;
            if ($base === false || strlen($base) !== strlen($address)) {
                continue;
            }
            if ($prefix === null) {
                if ($base === $address) {
                    return true;
                }

                continue;
            }
            if (preg_match('/\A[0-9]{1,3}\z/', $prefix) !== 1 || (int) $prefix > strlen($address) * 8) {
                continue;
            }

            $bits      = (int) $prefix;
            $whole     = intdiv($bits, 8);
            $remainder = $bits % 8;
            if (substr($base, 0, $whole) !== substr($address, 0, $whole)) {
                continue;
            }
            if ($remainder === 0 || ((ord($base[$whole]) ^ ord($address[$whole])) >> (8 - $remainder)) === 0) {
                return true;
            }
        }

        return false;
    }
}
