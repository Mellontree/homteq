<?php
session_start();
include("db.php");
$pagename="your login results"; //Create and populate a variable called $pagename 
echo "<link rel=stylesheet type=text/css href=mystylesheet.css>"; //Call in stylesheet
echo "<title>".$pagename."</title>"; //display name of the page as window title
echo "<body>";
include ("headfile.html"); //include header layout file
echo "<h4>".$pagename."</h4>"; //display name of the page on the web page

//capture the 2 values entered by the user in the form using the $_POST superglobal variable //assign these 2 values to 2 local variables
$email = $_POST['l_email'];
$password = $_POST['l_password'];
//display the content of the local variables to make sure the values are passed properly 
//echo "<p>Login email: ".$email."</p>";
//echo "<p>Login pwd: ".$password."</p>";



if (empty($email) or empty($password)) //if either the $email or the $password is empty 
{
    echo "<p><b>Login failed!</b>"; //display login error
    echo "<br>login form incomplete";
    echo "<br>Make sure you provide all the required details</p>"; 
    echo "<br><p> Go back to <a href=login.php>login</a></p>";
}

else 
{
	//SQL query to retrieve the record from the users table for which the email matches 
	//login email (in form)
    $SQL = "SELECT * FROM Users WHERE userEmail = '".$email."'"; //retrieve record if email matches
    $exeSQL = mysqli_query($conn, $SQL) or die (mysqli_error($conn)); //execute SQL query
    $nbrecs = mysqli_num_rows($exeSQL); //retrieve the number of records
}
 
if ($nbrecs ==0) //if nb of records is 0 i.e. if no records were located for which email matches 
//entered email
{
    echo "<p><b>Login failed!</b>"; // display login error
    echo "<br>Email not recognised</p>";
    echo "<br><p> Go back to <a href=login.php>login</a></p>";
}

else 
{
	//fetch results of the execution of the SQL query and store them in $arrayu
    $arrayu = mysqli_fetch_array($exeSQL); 
    if ($arrayu['userPassword'] <> $password)//if the pwd in the array do not matches the pwd 
    //entered in the form
    { 
        echo "<p><b>Login failed!</b>"; //display error message
        echo "<br>Password not valid</p>";
        echo "<br><p> Go back to <a href=login.php>login</a></p>";
    }
 
else 
{
    echo "<p><b>Login success</b></p>"; //display login success

    //store user id, user type, names into 4 session variables
    $_SESSION['userid'] = $arrayu['userId']; //create session variable to store the user id
    $_SESSION['fname'] = $arrayu['userFName']; //create session variable to store the user //firstN           
    $_SESSION['sname'] = $arrayu['userSName']; //create session variable to store the user surname
    $_SESSION['usertype'] = $arrayu['userType']; //create session variable to store the user type

    //Greet the user by displaying their name using $_SESSION['fname'] and $_SESSION['sname'] 
    echo "<p>Welcome, ". $_SESSION['fname']." ".$_SESSION['sname']."</p>"; 
    if ($_SESSION['usertype']=='C') //if user type is C, they are a customer 
    {
        echo "<p>User Type: homteq Customer</p>"; 
    }
    if ($_SESSION['usertype']=='A') //if user type is A, they are an admin 
    {
        echo "<p>User type: homteq Administrator</p>"; 
    }
    echo "<br><p>Continue shopping for <a href=index.php>Home Tech</a>";
    echo "<br>View your <a href=basket.php>Smart Basket</a></p>";
    }
}

include("footfile.html"); //include head layout
echo "</body>";
?>