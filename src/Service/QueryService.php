<?php

declare(strict_types=1);

namespace DataForge\Service;

use DataForge\Database\ScopedReader;
use DataForge\Exception\ValidationException;
use DataForge\Support\Logger;

final class QueryService
{
    public function __construct(
        private readonly ScopedReader $reader,
        private readonly Logger $logger,
        private readonly SqlGuard $guard,
        private readonly int $maxRows = 500,
        private readonly int $timeoutSeconds = 10,
    ) {}

    /**
     * @return array{columns: list<string>, rows: list<list<mixed>>, durationMs: int, truncated: bool, statement: string}
     */
    public function execute(string $database, string $sql): array
    {
        $maxRows   = min(1_000, max(1, $this->maxRows));
        $statement = $this->guard->inspect($sql, $maxRows + 1);
        try {
            $connection = $this->reader->connect($database);
            $connection->exec(sprintf('SET SESSION MAX_EXECUTION_TIME = %d', min(30, max(1, $this->timeoutSeconds)) * 1000));
            $connection->exec('SET SESSION TRANSACTION READ ONLY');
        } catch (\LogicException|\RuntimeException $exception) {
            $this->logger->warning('No se pudo abrir una conexión SQL de lectura', ['code' => $exception->getCode()]);
            throw new ValidationException(['La consola de lectura no está disponible. Revisa la configuración de MySQL y APP_KEY.']);
        }

        $started = hrtime(true);
        try {
            $result    = $connection->query($statement);
            $columns   = [];
            $rows      = [];
            $truncated = false;
            $bytes     = 0;
            if ($result !== false) {
                for ($index = 0; $index < $result->columnCount(); ++$index) {
                    $meta      = $result->getColumnMeta($index);
                    $columns[] = is_array($meta) ? (string) ($meta['name'] ?? '') : '';
                }
                while (($row = $result->fetch(\PDO::FETCH_NUM)) !== false) {
                    foreach ($row as $cell) {
                        $bytes += strlen((string) $cell);
                    }
                    if ($bytes > 2_097_152 || count($rows) === $maxRows) {
                        $truncated = true;
                        break;
                    }
                    $rows[] = array_values($row);
                }
            }
        } catch (\PDOException $exception) {
            $this->logger->info('MySQL rechazó una consulta', ['code' => $exception->getCode()]);
            throw new ValidationException(['MySQL rechazó la consulta. Revisa la sintaxis, los permisos y los límites de ejecución.']);
        }

        return [
            'columns'    => $columns,
            'rows'       => $rows,
            'durationMs' => (int) round((hrtime(true) - $started) / 1_000_000),
            'truncated'  => $truncated,
            'statement'  => $statement,
        ];
    }
}
