<?php
//Destroys user session and redirects to landing page
session_start();
session_destroy();
header("Location: /cw2/index.php");
exit();
?>