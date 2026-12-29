<?php
require 'bootstrap.php';
if (!$post) go('index.php#contact');
queryDB('INSERT INTO feedback(name,email,subject,message) VALUES(?,?,?,?)',
    [field('name'),field('email'),field('subject'),field('message')]);
go('index.php#contact','Thank you. Your feedback was saved.');
