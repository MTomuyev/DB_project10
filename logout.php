<?php
session_start();
session_destroy();
header("Location: maintenance_login.html");
exit;
?>
