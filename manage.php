<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$_SERVER['REQUEST_METHOD'] = 'CLI';
require 'bootstrap.php';
set_exception_handler(function ($error) {
    fwrite(STDERR, 'Operation failed. Check database settings and table definitions. Error code '.$error->getCode().PHP_EOL);
    exit(1);
});

if (($argv[1] ?? '') === 'create-admin') {
    $name = trim(readline('Admin username: '));
    $password = readline('New password (visible on this terminal): ');
    if (!$name || !trim($password)) exit(1);
    queryDB('INSERT INTO admins(username,password) VALUES(?,?)',[$name,password_hash($password,PASSWORD_DEFAULT)]);
    echo "Admin created.\n";
} elseif (($argv[1] ?? '') === 'migrate-passwords') {
    foreach (['users'=>'id','admins'=>'id','staff'=>'staff_id'] as $table=>$id) {
        queryDB("ALTER TABLE $table MODIFY password VARCHAR(255) NOT NULL");
        $count = 0;
        foreach (queryDB("SELECT $id,password FROM $table") as $row) {
            if (password_get_info($row['password'])['algoName'] !== 'unknown') continue;
            $hash = password_hash($row['password'],PASSWORD_DEFAULT);
            queryDB("UPDATE $table SET password=? WHERE $id=?",[$hash,$row[$id]]);
            $count++;
        }
        echo "$table updated: $count\n";
    }
} else {
    echo "Usage: php manage.php create-admin | migrate-passwords\n";
    exit(1);
}
