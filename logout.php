<?php
include_once("config/auth.php");

session_unset();
session_destroy();

header("Location: login.php?pesan=logout");
exit;
