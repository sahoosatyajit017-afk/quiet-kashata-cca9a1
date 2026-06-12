<?php

session_start();

/* DESTROY SESSION */

session_destroy();

/* REDIRECT TO HOMEPAGE */

header("Location: index.php");

exit();

?>