<?php
session_start();
include("db.php");
$pagename="smart basket"; //Create and populate a variable called $pagename 
echo "<link rel=stylesheet type=text/css href=mystylesheet.css>"; //Call in stylesheet
echo "<title>".$pagename."</title>"; //display name of the page as window title
echo "<body>";
include ("headfile.html"); //include header layout file
include ("detectlogin.php");
echo "<h4>".$pagename."</h4>"; //display name of the page on the web page

//if the value of the product id to be deleted (which was posted through the hidden field) is set
if (isset($_POST['del_prodid']))
{
    //capture the posted product id and assign it to a local variable $delprodid
    $delprodid=$_POST['del_prodid'];
    //unset the cell of the session for this posted product id variable
    unset ($_SESSION['basket'][$delprodid]);
    //display a "1 item removed from the basket" message
    echo "<p>1 item removed"; 
}

//if the posted ID of the new product is set i.e. if the user is adding a new product into the basket
if(isset($_POST['h_prodid']))
{

   //capture the ID of selected product using the POST method and the $_POST superglobal variable 
   //and store it in a new local variable called $newprodid
   $newprodid=$_POST['h_prodid'];

   //capture the required quantity of selected product using the POST method and $_POST superglobal //variable and store it in a new local variable called $reququantity
   $reququantity=$_POST['p_quantity'];

   //Display id of selected product 
   //echo "<p>Id of selected product: ".$newprodid."</p>";
   //Display quantity of selected product
   //echo "<p>Quantity of selected product: ".$reququantity."</p>";

   //create a new cell in the basket session array. Index this cell with the new product id. 
   //Inside the cell store the required product quantity 
   $_SESSION['basket'][$newprodid]=$reququantity;
   echo "<p><b>1 item added</b></p>";

}
//no id is being posted
else
{
	echo "<p><b>Your Smart Basket</b></p>";
}

//Create a variable $total and initialize it to zero
$total = 0;

//Create a HTML table with a header to display the content of the shopping basket 
//i.e. the product name, the price, the selected quantity and the subtotal
echo "<p><table id='baskettable'>";
echo "<tr>";
echo "<th>Product Name</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Remove</th>";
echo "</tr>";

//if the session array $_SESSION['basket'] is set
if (isset($_SESSION['basket'])) 
{
    //loop through the basket session array for each data item inside the session using a foreach loop
    //to split the session array between the index and the content of the cell
    //for each iteration of the loop store the id in a local variable $index & store the required //quantity into a local variable $value 
    foreach ($_SESSION['basket'] as $index => $value) 
	{
        //SQL query to retrieve from Product table details of selected product for which id matches //$index 
        $SQL ="SELECT prodId, prodName, prodPrice
               FROM Product
               WHERE prodId=".$index;

        //execute query and create array of records $arrayb
        $exeSQL=mysqli_query($conn, $SQL) or die (mysqli_error($conn));
        $arrayb=mysqli_fetch_array($exeSQL);        
        
        //create a new HTML table row
        echo "<tr>";
        //display product name using array of records $arrayb
        echo "<td>".$arrayb['prodName']."</td>";        
        //display product price using the array of records $arrayb
        echo "<td>&pound".$arrayb['prodPrice']."</td>";
        //display selected quantity of product retrieved from the cell of session array and now in $value
        echo "<td>".$value."</td>"; 
        //calculate subtotal, store it in a local variable $subtotal and display it
        $subtotal = $arrayb['prodPrice'] * $value;
        echo "<td>&pound".number_format($subtotal,2)."</td>";
        //increase total by adding the subtotal to the current total

        echo "<form action=basket.php method=post>";
        echo "<td>";
        echo "<input type=submit value='Remove' id='submitbtn'>";
        //create a hiden field to capture the id of the product to be removed, currently $index       
        echo "<input type=hidden name=del_prodid value=".$index.">";
        echo "</td>";
        echo "</form>";

        echo "</tr>";
        $total = $total + $subtotal;
    }
      
}
else
{
      //Display empty basket message
	  echo "<p>Empty Basket</p>";
}

// Display total
echo "<tr>";
echo "<td colspan=3><b>TOTAL</b></td>";
echo "<td><b>&pound".number_format($total,2)."</b></td>";
echo "<td></td>";
echo "</tr>";

echo"</table>";


//if basket session is set and basket element counter is greater than 0
if (isset($_SESSION['basket']) and count($_SESSION['basket'])>0) 
{
    //Display an anchor to clear the basket
    echo "<br><p><a href='clearbasket.php'>CLEAR BASKET</a></p>";
    //if the session user id $_SESSION['userid'] is set 
    //(i.e. if the user has logged in successfully)
    if (isset($_SESSION['userid'])) 
    {
        //display a Checkout anchor to link to checkout.php
        echo "<br><p><a href=checkout.php>CHECKOUT</a></p>";
    }
else 
  {
    //display a Signup anchor for new customers to link to signup.php
    echo "<br><p>New homteq customers: <a href='signup.php'>Sign up</a></p>";
    //display a Login anchor for returning customers to link to login.php
    echo "<p>Returning homteq customers: <a href='login.php'>Login</a></p>"; 
  }
}

include("footfile.html"); //include head layout
echo "</body>";
?>