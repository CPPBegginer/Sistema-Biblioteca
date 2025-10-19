<?php
function view($path, $data = []) {
    extract($data);
    require_once __DIR__ . "/../app/Views/{$path}.php";
}