<?php 
echo " csak teszt elindultam    <br>";   // Ezzel igazolom a prog. elindulását mert nincs nyomkötvetés

$adoszam = $_GET['Tajszam'];             // HTML tag-name -ben meadott váltoó itt érkezik meg

echo "Megkaptam az adószámot: " . $adoszam;   // Kiírom hogy tényleg megérkezik
$i=2;
$szum= 0;
                                            // Itt kezdődik a TAJ szám feldolgozása
              // Ciklus végig meg a TAJ szám elemein
 $szamjegy = substr($adoszam,$i,1);         // A számsorból egyesével kiemeljük a számot itt a 0. az első!!!!

Echo " Minta feladat az adat átadására a Frontendről Backenre . ";



?>







