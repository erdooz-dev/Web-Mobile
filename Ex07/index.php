<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8">
<title>Comments BLOG</title>

<link rel="stylesheet" href="./assets/css/styles.css" type="text/css">
    
<script src="./assets/js/comments.js"></script>

</head>
<body>
    
<?php

// Updated April 10, 2025 

require "../../pinclude/.secrets/dbConnect.inc";

if ($mysqli) {

    // Insert a new comment
    if (!empty($_POST['name']) && !empty($_POST['message'])) {

        $stmt = $mysqli->prepare(
            "INSERT INTO comments (name, message) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $_POST['name'], $_POST['message']);

        // Execute the prepared statement
        $stmt->execute();

        $stmt->close();
    }

    // Retrieve all comments
    $sql = "SELECT name, message FROM comments";

    $result = $mysqli->query($sql);

    $records = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $records[] = $row;
        }
    }

}

?>




<h1>Comments</h1>
<div id='list'>

<ul>
    <?php
    if (!empty($records)) {
        foreach ($records as $record) {
            echo "<li>";
            echo "<strong>" . htmlspecialchars($record['name']) . ":</strong> ";
            echo htmlspecialchars($record['message']);
            echo "</li>";
        }
    }
    ?>
</ul>
</div>

    <!-- Insert a border in the code  -->
    

    
<form action="index.php" method="POST"  >

<span class="InputClass">Name:</span>  <input class="InputClass" type ='text' name="name" id ='name' placeholder="Enter name" >
<p>&nbsp;</p>
<span class="InputClass">Comment:</span><br  > <textarea class="InputClass" id="message" name="message" cols="90" placeholder="Enter your comment..."></textarea>
  <p><div style="border:4px solid black; width:6em; padding:5px; margin-bottom:30px;" 
    onmouseover="this.style.backgroundColor='yellow';this.style.cursor='pointer'"
    onmouseout="this.style.backgroundColor=''"> 
    
    <input type = "submit" value="Add to the list"> <br>
  
    </div>
</form>
    
    
    
    
     <!-- Insert a border in the code -->
    
    
    
    
<footer>
   
<?php
$filename = 'index.php';
if (file_exists($filename)) {
    echo "Last modified: " . date ("l, F d, Y h:ia", filemtime($filename));
}
?>
		<div class="img_box">

<a	href="http://solace.ist.rit.edu/~em5694/240/modularsitedone/"> 
    <img id="demo" src="./assets/images/home_blue.png" 
    alt="HOME" title="HOME" ></a><br>
     
   <a href="http://solace.ist.rit.edu/~em5694/240/modularsitedone/">Back to Home</a>
         </div>
         <p>
    <a href="https://validator.w3.org/nu/#textarea">
        <img src="https://www.w3.org/Icons/valid-html40"
             alt="Valid HTML!"
             height="31"
             width="88">
    </a>
</p>
 
    
</footer>
</body>
</html>
