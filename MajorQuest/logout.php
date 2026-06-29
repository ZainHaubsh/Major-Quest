<?php
session_start();
session_destroy();

header('Location: public_page.php'); 
exit();
?>
