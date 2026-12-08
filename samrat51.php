
<?php
$conn = mysqli_connect("localhost", "root", "1817", "college");

if ($conn) {
    echo "Database connected successfully.";
}
else {
    echo "Connection failed: " . mysqli_connect_error();
}
?>