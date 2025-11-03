<?php

$databaseHost = '127.0.0.1';         // mivel a PHP és a MySql ugyanazon a gépen van ezért az ip localhost
$databaseUsername = 'csongitanba';   // itt a saját usered amit def. a MySql-ben pl: c132ancsav
$databasePassword = 'QueenYello63';           // itt az a jelszó amit a MySql-ben user létrehozásakor megadtál
$databaseName = 'csongiba_Db';              // itt az az új adatbázis amit majd most hozol tétre és amibe maj a táblákat majd létrehozod

// 1. Kapcsolódunk az adatbázis szerverhez (adatbázisnév nélkül)
$conn = mysqli_connect($databaseHost, $databaseUsername, $databasePassword);

// Ha sikertelen lenne a kapcsolódás, pl nem figyelne a MySql a 3306 port-on
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}else{
    echo "sikeres MySql kapcsolódás";
}

// 2. Létrehozzuk az adatbázist, ha még nem létezik
$sql = "CREATE DATABASE IF NOT EXISTS $databaseName";
if (mysqli_query($conn, $sql)) {
    echo "Adatbázis ellenőrizve/létrehozva.<br>";
} else {
    echo "Hiba az adatbázis létrehozásakor: " . mysqli_error($conn);
}

// 3. Most már hozzá kapcsolódunk az új létrehozott adatbázishoz
mysqli_select_db($conn, $databaseName);

// 4. Létrehozzuk a táblatervben eltervezett táblátkat
$statement = "CREATE TABLE IF NOT EXISTS users (
    user_num INT PRIMARY KEY AUTO_INCREMENT,
    user_id VARCHAR(20) NOT NULL,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL
)";
if (mysqli_query($conn, $statement)) {
    echo "Users tábla ellenőrizve/létrehozva.<br>";
} else {
    echo "Hiba a tábla létrehozásakor: " . mysqli_error($conn);
}


// Bezárjuk az adatbázis kapcsolatot.
mysqli_close($conn);
?>
