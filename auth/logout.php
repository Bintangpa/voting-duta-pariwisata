<?php
require_once __DIR__ . '/../config/koneksi.php';
$_SESSION = [];
session_destroy();
redirect(BASE . '/pages/index.php');
