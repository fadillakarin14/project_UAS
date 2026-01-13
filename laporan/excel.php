<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan_nota.xls");
include '../config/database.php';
?>
<table border="1">
<tr><th>Tanggal</th><th>Pelanggan</th><th>Total</th></tr>
<?php
$q=mysqli_query($conn,"SELECT * FROM nota");
while($d=mysqli_fetch_array($q)){
echo "<tr>
<td>$d[tanggal]</td>
<td>$d[pelanggan]</td>
<td>$d[total]</td>
</tr>";
}
?>
</table>
