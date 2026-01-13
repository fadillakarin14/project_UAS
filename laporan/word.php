<?php
header("Content-type: application/msword");
header("Content-Disposition: attachment; filename=laporan_nota.doc");
include '../config/database.php';
?>
<h2>Laporan Nota SakuraNote</h2>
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
