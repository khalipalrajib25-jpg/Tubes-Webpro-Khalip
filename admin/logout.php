<?php
session_start();
unset($_SESSION['admin']);
unset($_SESSION['admin_nama']);
header("Location: login.php");
exit();