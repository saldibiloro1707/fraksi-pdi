<?php
session_start();
session_destroy();

// Karena logout.php ada di admin/, naik satu folder ke root
header("Location: ../index.php");
exit;
?>
