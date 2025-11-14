<?php
session_start();
session_unset();
session_destroy();
header("Location: index.php"); // 👈 Goes back to Homepage
exit();
?>
