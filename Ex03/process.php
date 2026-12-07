<?php

$visitor  = $_POST['visitor'];
$groupNum = $_POST['groupNum'];
$vdate    = $_POST['vdate'];
$place    = $_POST['fplace'];
$rating   = $_POST['rating'];

$destination_email = "RITISTprofessor@gmail.com,em5694@rit.edu";

$email_subject = "Queens, NY - visitor $visitor";

$email_body = "Visitor name  $visitor\n";

$email_body .= "Group Size $groupNum\n";

$email_body .= "Date Visited=$vdate\n";

$email_body .= "Favorite Place $place\n";


// Get checkbox locations
if (isset($_POST['locations'])) {

    $locations = implode(", ", $_POST['locations']);

    $email_body .= "Locations Visited $locations\n";

} else {

    $email_body .= "Locations Visited None selected\n";
}


$email_body .= "Rating -> $rating\n";


if (isset($_POST['multipleVisits'])) {

    $email_body .= "\nUser has previously visited Queens, NY (multiple times)\n";

}


// Date PHP code was updated
$email_body .= "\n Updated September 2026 \n";


mail($destination_email, $email_subject, $email_body);

echo "Data Sent\n";

?>