<?php
    function dbConnect() {
        $host = getenv("DB_HOST");
        $port = getenv("DB_PORT");
        $databasename = getenv("DB_NAME");
        $username = getenv("DB_USERNAME");
        $password = getenv("DB_PASSWORD");

        $connectionstring = "host=$host port=$port dbname=$databasename user=$username password=$password";

        $db = pg_connect($connectionstring);

        if(!$db){
            echo "Error: Database connection can't be established";
            exit;
        }

        return $db;
    }

    function dbQuery($db, $sql){
        $result = pg_query($db, $sql);
        if(!$result){
            echo pg_last_error($db);
            pg_close($db);
            exit;
        }

        return $result;
    }
?>