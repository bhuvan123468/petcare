<?php
require 'bootstrap.php';
if ($post) {
    $_SESSION = [];
    session_destroy();
}
go('index.php');
