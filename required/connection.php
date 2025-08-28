<?php
    $server='localhost';
    $user='root';
    $password='';
    $db='iNotes';

        try
        {
            $con=mysqli_connect($server,$user,$password,$db);

            // echo "connected!<br>";
        }
        catch(Exception $e){
                die("uneble to connected:".$e->getMessage());
        }
?>