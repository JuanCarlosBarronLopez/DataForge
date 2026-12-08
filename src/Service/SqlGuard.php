<?php

declare(strict_types=1);

namespace DataForge\Service;

use DataForge\Exception\ValidationException;

final class SqlGuard
{
    private const MAX_LENGTH = 20_000;

    public function inspect(string $sql, int $maxRows): string
    {
        $sql = trim($sql);
        if ($sql === '') {
            throw new ValidationException(['Escribe la consulta que quieres ejecutar.']);
        }
        if (strlen($sql) > self::MAX_LENGTH) {
            throw new ValidationException(['La consulta es demasiado larga.']);
        }

        $tokens = "~\x27(?:\x27\x27|\\\\.|[^\x27\\\\])*\x27|\"(?:\"\"|\\\\.|[^\"\\\\])*\"|`(?:``|[^`])*`|--(?=\\s)[^\\r\\n]*|\#[^\\r\\n]*|/\\*.*?\\*/|[^\\s]~s";
        $parsed = preg_match_all($tokens, $sql, $matches, PREG_OFFSET_CAPTURE);
        if ($parsed === false) {
            throw new ValidationException(['No se pudo leer la consulta.']);
        }

        $mask = $sql;
        $end  = 0;
        foreach ($matches[0] as [$token, $offset]) {
            $length = strlen($token);
            if (str_starts_with($token, '/*!') || str_starts_with($token, '/*+')) {
                throw new ValidationException(['La consola no admite comentarios ejecutables ni sugerencias del optimizador.']);
            }
            if ($length > 1) {
                $mask = substr_replace($mask, str_repeat(' ', $length), $offset, $length);
            }
            if ($token !== ';' && !str_starts_with($token, '/*') && !str_starts_with($token, '--') && $token[0] !== '#') {
                $end = $offset + $length;
            }
        }

        $mask = strtoupper(trim($mask));
        if (str_contains(rtrim($mask, ';'), ';') || str_ends_with($mask, ';;')) {
            throw new ValidationException(['Ejecuta un solo enunciado por consulta.']);
        }
        if (preg_match('/\A(SELECT|WITH|DESCRIBE|DESC|EXPLAIN|SHOW)\b/', $mask, $kind) !== 1
            || preg_match('/\b(?:INTO|LOCK|OUTFILE|DUMPFILE|LOAD_FILE|GET_LOCK|RELEASE_LOCK|SLEEP|BENCHMARK|INSERT|UPDATE|DELETE|REPLACE)\b/', $mask) === 1
            || ($kind[1] === 'SHOW' && preg_match('/\ASHOW\s+(?:(?:FULL\s+)?TABLES|(?:FULL\s+)?(?:COLUMNS|FIELDS)|INDEX(?:ES)?|KEYS)\b/', $mask) !== 1)) {
            throw new ValidationException(['La consola solo admite consultas de lectura y metadatos de tablas.']);
        }

        $statement = substr($sql, 0, $end);
        if (in_array($kind[1], ['SELECT', 'WITH'], true) && preg_match('/\bLIMIT\b/', $mask) !== 1) {
            $statement .= sprintf(' LIMIT %d', $maxRows);
        }

        return $statement;
    }
}
