<?php

declare(strict_types=1);

namespace DataForge\Database;

use DataForge\Support\Identifier;

final class ScopedReader
{
    public function __construct(
        private readonly ConnectionFactory $connections,
        private readonly string $key,
    ) {}

    public function connect(string $database): \PDO
    {
        if (preg_match('/\A[a-f0-9]{64}\z/i', $this->key) !== 1) {
            throw new \LogicException('APP_KEY no configurada.');
        }
        if (!Identifier::isValid($database) || strcasecmp($database, $this->connections->systemDatabase()) === 0
                                            || in_array(strtolower($database), ['mysql', 'sys', 'performance_schema', 'information_schema'], true)) {
            throw new \LogicException('Base de datos no apta para la consola.');
        }

        $fingerprint = hash_hmac('sha256', $database, $this->key);
        $username    = 'omn_ro_'.substr($fingerprint, 0, 24);
        $password    = 'Om1!'.hash_hmac('sha256', 'reader:'.$database, $this->key);

        try {
            return $this->connections->reader($database, $username, $password);
        } catch (\PDOException $exception) {
            if (!in_array((int) ($exception->errorInfo[1] ?? 0), [1044, 1045], true)) {
                throw $exception;
            }
        }

        // The management connection executes only server-generated provisioning statements.
        $manager = $this->connections->server();
        $account = sprintf("'%s'@'%%'", $username);
        // MySQL interprets _ as a schema wildcard in grants when partial_revokes is disabled.
        $partialRevokes = $manager->query('SELECT @@GLOBAL.partial_revokes');
        if ($partialRevokes === false) {
            throw new \RuntimeException('MySQL no informó partial_revokes.');
        }
        $scope = (int) $partialRevokes->fetchColumn() === 1 ? $database : str_replace('_', '\_', $database);

        $manager->exec(sprintf("CREATE USER IF NOT EXISTS %s IDENTIFIED BY '%s'", $account, $password));
        $manager->exec(sprintf('GRANT SELECT ON `%s`.* TO %s', $scope, $account));

        return $this->connections->reader($database, $username, $password);
    }
}
