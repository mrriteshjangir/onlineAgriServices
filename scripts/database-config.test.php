<?php
$connection = require __DIR__ . '/../database.php';
if ($connection->query('SELECT 1')->fetch_row()[0] != 1) throw new RuntimeException('Configured database check failed');
echo "PASS: deployment-environment database connection\n";
