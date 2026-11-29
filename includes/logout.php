<?php
session_start(); // start the session 

unset($_SESSION['admin']);

header("location: /index.html ");

exit();
