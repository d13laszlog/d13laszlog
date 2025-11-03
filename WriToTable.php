<?php

 //  változók kiolvasása a Global változókból
   $user_id =$_GET['user_id'];
   $username =$_GET['username'];
   $password=$_GET['password'];
   $email   = $_GET['email'];

// Debud: Ellenörizzök az adatok megérkeztek-e
/*
echo $username . "<br>";
echo $password1 . "<br>";
echo $password2 . "<br>";
echo $name  . "<br>";
echo $email  . "<br>";  */


// Ellenőrizni kell az adatokat hogy helyesek-e?!

// Jelenleg tovább engedjük a programot hibás adatokkal!!!!

// Kapcsolódás az adatbázishoz

$databaseHost = '127.0.0.1';         // szerver IP címe
$databaseUsername = 'csongitanba';      //  adatbázisban a user neve
$databasePassword = 'QueenYello63';         //  adatbázisban a user jelszava
$databaseName = 'csongiba_db';            //   MySql-ben az adabázis neve!

// kapcsolódunk az adatbátishoz!
$conn = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);


  // Ha nem sikrül kapcsolódni akkor megállunk!
 if ($conn->connect_errno) {
  // ide csak akkor lép ba ha hibás a DB megnyitása!
  echo $conn->connect_errno;
   die();    // Program megszakítás
 }

 $sql="INSERT INTO USERS (user_id,username,email,password) VALUES ('$user_id', '$username', '$email','$password')";
    $stmt_prepare = mysqli_prepare($conn, $sql);
    mysqli_stmt_execute($stmt_prepare);
echo " adatok sikeresen beírva a táblába!";




?>
