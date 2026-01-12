
<?php
include "db.php";
$r=$conn->query("SELECT DATE(created_at) d, COUNT(*) c FROM transactions GROUP BY d");
$data=[];
while($row=$r->fetch_assoc()) $data[]=$row;
echo json_encode($data);
?>
