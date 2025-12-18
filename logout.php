<?php
session_start();
$_SESSION = array();
session_destroy();
header("Location: /beautytouch/pages/halamanakhir.php");
exit();
?>
