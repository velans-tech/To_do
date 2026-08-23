<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    toggleTask((int)$_POST['id']);
}

header('Location: index.php');
exit;
