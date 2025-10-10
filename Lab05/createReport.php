<?php


session_start();
require_once "./utilFunctions.php";
if( $_SESSION['Username'] == null){
    echo "You must be logged in to access this page. Please click  <a href ='./login.html'> this link </a> to login.";
    exit;
}
else{
    echo "Hello " . $_SESSION['Username'] . ", you are logged in.<br>";
    echo "You can log out by clicking <a href ='./logout.php'> this link </a>.<br><br>";
}


require_once "./utilFunctions.php";


$Options = $_POST['Options'] ?? [];

showSelectedOptions($_POST['Options'] ?? []);

echo "<br>";
echo "The table below shows all the users sorted alphabetically by name who selected at least one of the optuons you selected.<br>";
echo "<br>";

if(in_array("R", $Options) || in_array("JCT", $Options) || in_array("C", $Options) || in_array("B", $Options)){    
}
else{
    echo "Please hit the back arrow and select at least one option<br>";
    $Good_input = false;
}

$filename = "LOG.txt";

[$headers, $reported_array] = getReportedRowsByOptions($filename, $Options);



// Sort the reported_array by the name alphabetically
usort($reported_array, function($a, $b) {
    return strcmp($a[3], $b[3]);
});

printReportTable($headers, $reported_array);


exit;
?>
