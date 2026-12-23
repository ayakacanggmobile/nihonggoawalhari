<?php

$conn = mysqli_connect("127.0.0.1", "root", "");

if (!$conn) {
    die(mysqli_connect_error());
}

$result = mysqli_query($conn, "SHOW DATABASES");

while($row = mysqli_fetch_array($result)){
    echo $row[0]."<br>";
}