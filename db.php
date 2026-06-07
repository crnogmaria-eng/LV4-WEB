<?php

$con = mysqli_connect(
    "localhost",
    "root",
    "",
    "lv4_glazba"
);

if (!$con) {
    die("Greška spajanja: " . mysqli_connect_error());
}

?>