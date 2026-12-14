
<?php

const DATABASE_HOST = '127.0.0.1';
const DATABASE_PORT = '3306';
const DATABASE_NAME = 'student_records_db';
const DATABASE_USERNAME = 'root';
const DATABASE_PASSWORD = '';
const DATABASE_CHARSET = 'utf8mb4';

function getDatabaseConnection()
{
    static $databaseConnection = null;

    if ($databaseConnection !== null) {
        return $databaseConnection;
    }

    $dataSourceName = 'mysql:host=' . DATABASE_HOST
        . ';port=' . DATABASE_PORT
        . ';dbname=' . DATABASE_NAME
        . ';charset=' . DATABASE_CHARSET;

    $connectionOptions = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $databaseConnection = new PDO(
            $dataSourceName,
            DATABASE_USERNAME,
            DATABASE_PASSWORD,
            $connectionOptions
        );

    } catch (PDOException $exception) {

        error_log('Database connection failed: ' . $exception->getMessage());

        http_response_code(500);

        exit(
            'The system could not connect to the database. '
            . 'Please check your MySQL server, port, credentials, '
            . 'and database name.'
        );
    }

    return $databaseConnection;
}

?>
