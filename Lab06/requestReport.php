<?php

session_start();
require_once "./utilFunctions.php";
if( $_SESSION['Username'] == null){
    echo "You must be logged in to access this page. Please click  <a href ='./login.php'> this link </a> to login.";
    exit;
}
else{
    echo "Hello " . $_SESSION['Username'] . ", you are logged in.<br>";
    echo "You can log out by clicking <a href ='./logout.php'> this link </a>.<br><br>";
}

?>
<!doctype html>
<html> 

<head>
    <meta charset="UTF-8">
    <meta name="description" content="BCM homepage">
    <meta name="author" content="Brendan Lewis">
    <meta name="keywords" content="Ministry, Baptist, Bible,USNA">
    <title>  BCM report requesting</title>
    <link rel="stylesheet" href="styles.css">
    
</head>

<body>
    
    <div class="Header" style="display:flex; justify-content: center; align-items: center;">
        <header>  
            <h1> Navy BCM </h1>
        
        </header>
    </div>


    
    <div> 
        <form method="post" action="createReport.php">
            
            <h3>What do you want to sort the database by?</h3>
           

            Attendees answers to: I want to 
            <br>Be reached out to <input type="checkbox" name="Options[]" value="R">
            <br>Join the core team <input type="checkbox" name="Options[]" value="JCT">
            <br>Learn more about churches near me <input type="checkbox" name="Options[]" value="C">
            <br>Be baptized <input type="checkbox" name="Options[]" value="B">

            <br> <br>

            

            <input type="hidden" name="type" value="class">
            <input type="hidden" name="event" value="4">
            <br> 
            <input type="submit" value="Submit Form">
            <input type="reset" value="Clear Form">
        </form>
    </div >



    <div class="footer">
        <footer>
            <br><br><br>
            <p style="text-align: center; font-size: large;"> Where friend's become family and the Lord is glorified</p>
            <p>Website designed by Brendan Lewis - Email
            <a href="mailto:m263708@usna.edu"> m263708@usna.edu</a> 
            for questions</p> 
            <a href="./index.php"> Homepage </a>
        </footer>
    </div>
</body>
</html>



