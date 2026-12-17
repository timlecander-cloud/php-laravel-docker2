<?php
function getDbConnection() {
    $GLOBALS['dbConnection'] = $GLOBALS['dbConnection'] ?? null;
    if ($GLOBALS['dbConnection'] === null) {
    $connStr = getenv('DATABASE_URL');
    
    if (!$connStr) {
        throw new Exception("DATABASE_URL environment variable is not configured.");
    }
        $dbconn = pg_connect($connStr);

        if (!$dbconn) {
            throw new Exception("Database connection failed: " . pg_last_error());
        }

        $GLOBALS['dbConnection'] = $dbconn;
    }
    return $GLOBALS['dbConnection'];
}
?>
