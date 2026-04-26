<?php
require 'config/db.php';
require 'classes/Wisata.php';

$wisata = new Wisata($conn);
$wisata->delete($_GET['id']);

header("Location: index.php");