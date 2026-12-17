<?php
session_start();
include '../../includes/config.php';  // ← UBAH DARI ../includes
session_destroy();
header("Location: login.php");
exit;
?>
