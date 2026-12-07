
<?php
    $page = 'home';
    $path = '';

    require $path . 'assets/inc/header.php';

    require $path . '../../pinclude/.secrets/dbConnect.inc';

    $sql = "SELECT content FROM modularSite WHERE page='$page'";
    $result = $mysqli->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo $row['content'];
        }
    } else {
        echo "Page content not found.";
    }

    require $path . 'assets/inc/footer.php';

    mysqli_close($mysqli);
?>