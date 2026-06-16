<?php

if (preg_match('/\.(?:png|jpg|jpeg|gif|webp|css|js)$/)', $_SERVER["REQUEST_URI"])) {
    return false;
} else {
    $_SERVER['SCRIPT_NAME'] = '/index.php';
}