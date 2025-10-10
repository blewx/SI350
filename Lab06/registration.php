<!DOCTYPE html>

<html> 

<div>
        <?php
            session_start();  // Start the session to check login state

            $logged_in = false;
            if( $_SESSION['Username'] != null){
                $logged_in = true;
            }
        ?>
        
        <?php if ($logged_in): ?>
        <header class="navbar">
                <a href="./index.php" class="no-link-style"> Index</a>
                <a href="./schedule.php" class="no-link-style"> Schedule</a>
                <a href="./registration.php" class="no-link-style"> Registration</a>
                <a href="./requestReport.php" class="no-link-style"> Request-Report</a>
                <a href="./logout.php" class="no-link-style"> Logout</a>
        </header>
        <?php else: ?>
        <header class="navbar">
                <a href="./index.php" class="no-link-style"> Index</a>
                <a href="./schedule.php" class="no-link-style"> Schedule</a>
                <a href="./registration.php" class="no-link-style"> Registration</a>
                <a href="./login.php" class="no-link-style"> Login</a>
        </header>
        <?php endif; ?>
    </div>

<head>
    <meta charset="UTF-8">
    <meta name="description" content="BCM homepage">
    <meta name="author" content="Brendan Lewis">
    <meta name="keywords" content="Ministry, Baptist, Bible,USNA">
    <link rel="stylesheet" href="styles.css">
    <title>  BCM Registration</title>

    
</head>

<body>
    
    <div class="Header" style="display:flex; justify-content: center; align-items: center;">
        <header>  
            <h1> Navy BCM </h1>
        </header>
    </div>


    
    <div> 
        <form method="post" action="submit.php">
            Date <input type="date" name="date" value="<?php echo $date;?>">
            <br> 
            
            Email <input type="email" name="email" required>
            <br> 

            <label for="formpassword">Password:
                <input type="password" name="password">
            </label>
            
            <br><br>
            
            What is your name? <input type="text" name="name" placeholder="">
            <br>
            What is your phone number? <input type="text" name="phone number" placeholder="">
            <br> 
            What is your company? <input type="text" name="company" placeholder="">
            <br>  
            What is your class year? <input type="text" name="class year" placeholder="text">
            <br> 

            What do you know about Christ <textarea name="Knowledge of Christ" rows="3" cols="25"></textarea>
            <br> <br>

            How did you hear about us? 
            <br>
            ECA Fair <input type="radio" name="Heard from" value="ECA_Fair" checked>
            Friend <input type="radio" name="Heard from" value="Friend">
            BCM attendee <input type="radio" name="Heard from" value="BCM_attendee">
            Other <input type="radio" name="Heard from" value="Other">
            <br> 
            <br>

            I want to 
            <br>Be reached out to <input type="checkbox" name="Options[]" value="R">
            <br>Join the core team <input type="checkbox" name="Options[]" value="JCT">
            <br>Learn more about churches near me <input type="checkbox" name="Options[]" value="C">
            <br>Be baptized <input type="checkbox" name="Options[]" value="B">

            <br> <br>

            
            Would you rather
            <select name="Would you rather">
                <option value="Climb the tallest mountain">Climb the tallest mountain</option>
                <option value="Travel to the bottom of the sea">Travel to the bottom of the sea</option>
                <option value="Go sky diving ">Go sky diving</option>
            </select>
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



