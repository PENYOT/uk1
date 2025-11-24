<?php
$connect = mysqli_connect('localhost', 'root', '', 'uk_galeri');
if (!$connect) die('Connection failed');
$query = 'DESCRIBE komentarfoto';
$result = mysqli_query($connect, $query);
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . ' - ' . $row['Type'] . '<br>';
}
