<?php
header('Content-Type: application/json');
include 'Koneksi.php';
$result=$conn->query("select * from mobil");
$mobil=array();
while($row=$result->fetch_assoc()){
    $mobil[]=$row;
}
echo json_encode($mobil);
?>