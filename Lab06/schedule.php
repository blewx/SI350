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
    <title>  BCM Schedule</title>

    <style type="text/css">
        table, td, th {
        border: 1px solid black;
    }
  </style>
</head>

<body>
    
    <div class="Header" style="display:flex; justify-content: center; align-items: center;">
        <header>  
            <h1> Navy BCM </h1>
        </header>
    </div>

    <div>
        <table>

            <caption>
                <center>This Week!</center>
            </caption>

            <thead>
                <tr>
                    <th>Times</th>
                    <th>Monday</th>
                    <th>Tuesday</th>
                    <th>Wednesday</th>
                    <th>Thursday</th>
                    <th>Friday</th>
                    <th>Saturday</th>
                    <th>Sunday</th>
                    <th>Looking forward</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Morning - 06:00</td>
                    <td colspan=5><center>Prayer in Mitscher </center></td>
                    
                    <td rowspan="2">Rest :)</td>
                    <td rowspan="2"> Church!</td>
                    <td rowspan="3"> TBD</td>
                </tr>
                <tr>
                    <td>T-Period - 12:40</td>
                    <td> D groups</td>
                    <td>League Meeting with Carter</td>
                    <td colspan="3"><center>D groups</center></td>

                    
                </tr>
                <tr>
                    <td>Evening - 19:20</td>
                    <td></td>
                    <td>BCM!</td>
                    <td> Mens and Womens Bible studies</td>
                    <td colspan="4"></td>
                    
                </tr>
                
            </tbody>

            <tfoot>
                <tr>
                    <th>Special Events</th>
                    <th colspan="6"></th>
                    <th>Core Team meeting at 21</th>
                    <th></th>
                </tr>
            </tfoot>

        </table>
    </div>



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



