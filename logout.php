<?php
session_start();
session_destroy();
header('Location: ds3.php');
exit();
?>