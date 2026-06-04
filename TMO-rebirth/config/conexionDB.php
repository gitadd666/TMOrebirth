<?php

$serverName = "VIDAL\\SQLEXPRESS";
$database = "TMOrebirth";

$connectionInfo = array(
    "Database" => $database,
    "CharacterSet" => "UTF-8",
    "TrustServerCertificate" => true
);

$conn = sqlsrv_connect($serverName, $connectionInfo);

if ($conn === false) {
    die("Error de conexión:<br><pre>" . print_r(sqlsrv_errors(), true) . "</pre>");
}
