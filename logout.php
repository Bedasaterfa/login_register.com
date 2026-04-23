<?php
session_start();
session_destroy();
header("Location: index.php"); // change if your file name is different
exit();