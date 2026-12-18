<?php

namespace Framework\Repositories;

use Framework\Database\PDOProvider;
use PDO;

/**
 * Represents the base class for repositories that provide one with a database connection.
 */
readonly abstract class Repository
{
    /**
     * @var PDO Represents the database connection to use.
     */
    protected PDO $pdo;

    /**
     * Initializes a new instance of the {@see Repository} class.
     *
     * @param PDOProvider $pdoProvider The database connection provider that holds the connection to use.
     */
    public function __construct(PDOProvider $pdoProvider)
    {
        $this->pdo = $pdoProvider->getConnection();
    }
}