<?php
$connect = mysqli_connect('localhost', 'root', '', 'uk_galeri');
if (!$connect) die('Connection failed');

$query = "ALTER TABLE komentarfoto ADD COLUMN email VARCHAR(255) NULL";
if (mysqli_query($connect, $query)) {
    echo "Column added successfully";
} else {
    echo "Error: " . mysqli_error($connect);
}
