<?php
session_start();
include "../config/db.php";

$user_id = $_SESSION['user_id'];

# ADD BILL
if(isset($_POST['add_bill'])){

$bill_name = $_POST['bill_name'];
$amount = $_POST['amount'];
$due_date = $_POST['due_date'];

$sql="INSERT INTO bills(user_id,bill_name,amount,due_date)
VALUES('$user_id','$bill_name','$amount','$due_date')";

$conn->query($sql);

echo "Bill Added Successfully!";
}

?>

<h2>Add Bill</h2>

<form method="POST">

Bill Name <br>
<input type="text" name="bill_name" required><br><br>

Amount <br>
<input type="number" name="amount" required><br><br>

Due Date <br>
<input type="date" name="due_date" required><br><br>

<button name="add_bill">Add Bill</button>

</form>

<hr>

<h2>Upcoming Bills (Next 5 Days)</h2>

<?php

$sql="SELECT * FROM bills 
WHERE user_id='$user_id' 
AND due_date <= DATE_ADD(CURDATE(),INTERVAL 5 DAY)";

$result=$conn->query($sql);

if($result->num_rows > 0){

while($row=$result->fetch_assoc()){

echo "<p style='color:red;font-weight:bold;'>
⚠ ".$row['bill_name']." - ₹".$row['amount']." - Due: ".$row['due_date']."
</p>";

}

}else{

echo "No bills due soon.";

}

?>

<br><br>

<a href="../dashboard/dashboard.php">Back to Dashboard</a>