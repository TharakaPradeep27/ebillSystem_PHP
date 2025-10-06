<?php 
    $servername = "localhost";
    $username = "root" ;
    $password = "" ;
    $dbname = "ebillsystem";
    $connection = new mysqli($servername , $username , $password , $dbname);

    if($connection -> connect_error){
        die("connection failed" . connect_error);
    }else{
        echo "connect successfully";
    }
?>