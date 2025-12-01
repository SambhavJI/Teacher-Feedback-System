<?php
include 'config/db.php';
header("Content-Type: text/xml; charset=utf-8");

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<teachers>\n";
$res = $conn->query("SELECT id,name,department FROM teachers");
while($row = $res->fetch_assoc()){
    echo "  <teacher>\n";
    echo "    <id>".htmlspecialchars($row['id'])."</id>\n";
    echo "    <name>".htmlspecialchars($row['name'])."</name>\n";
    echo "    <department>".htmlspecialchars($row['department'])."</department>\n";
    echo "  </teacher>\n";
}
echo "</teachers>";
?>
