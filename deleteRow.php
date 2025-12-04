
<?php
include "connection.php";
 $sql = "DELETE FROM cours WHERE id='".$_POST['id']."' ";
    if ($conn->query($sql) === TRUE) {
       header("Location: index.php");
    } else {
        echo "Error deleting record: ";
    }
header("Location: index.php"); 
exit;
?>