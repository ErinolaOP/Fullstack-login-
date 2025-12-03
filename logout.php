<?php
session_start();
session_unset(); // Deletes all session variables
session_destroy(); //Terminates active session and deletes all sessiondata from the server with this
header("Location: index.php"); //Redirected to index.php using header redirect
exit(); //Ensures script execution stops after redirection



?>