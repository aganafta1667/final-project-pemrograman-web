<?php
require_once __DIR__ . '/includes/functions.php';
$_SESSION = [];
session_destroy();
session_start();
flash('success', 'Anda telah keluar dari sistem.');
redirect('login.php');
