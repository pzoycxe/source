<?php

    $conn = mysqli_connect("localhost", "islem", "password", "project");

    if(!$conn){
        die("db_conn error" . mysqli_connect_error());
    }
