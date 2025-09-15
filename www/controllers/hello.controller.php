<?php

$name = "Sam";



function calgary_now() {
    date_default_timezone_set("America/Edmonton");
 return date("F j, Y, g:i a");
}

require "../views/hello.view.php";