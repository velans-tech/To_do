<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['title'] ?? ''))) {
    addTask($_POST['title']);
}


header('Location: index.php');
exit;
