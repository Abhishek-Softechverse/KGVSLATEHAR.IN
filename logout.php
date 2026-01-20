<?php

session_unset();
session_destroy();

header("Location: /kgvs-ngo/public/login.php");
exit;
