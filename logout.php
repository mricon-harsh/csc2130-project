<?php
// logout.php - Ends the session and goes back to the home page
require_once "includes/functions.php";

session_unset();     // remove all session data
session_destroy();   // end the session

header("Location: index.php");
exit;
