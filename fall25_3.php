<?php
$server="localhost";
$user="root";
$password="";
$dbname="campus_library";
$port="3306";

$conn= new mysqli($server,$user,$password,$dbname,$port);

//Check connection
    if($conn->connect_error){
        die("Connection failed: " . $conn->connect_error);
    }

#Q1
    $sql1="SELECT Status , COUNT(LoanID) AS totalno
FROM book_loans
GROUP BY Status
HAVING totalno>1";

$result= $conn->query($sql1);

while($row= $result->fetch_assoc()){

    echo $row['Status'] ." ". $row['totalno']."<br>"; 
}

#Q2 Update
$sql2="UPDATE book_loans
SET Status='Grace period', PenaltyFee=0
WHERE Status='Overdue'AND DaysOverdue<7; ";

$result=$conn->query($sql2);


#Q3 Update
$sql3=" UPDATE book_loans
SET PenaltyFee=PenaltyFee+PenaltyFee*0.1
WHERE PenaltyFee>20 AND PenaltyFee=PenaltyFee+PenaltyFee*0.1<50;";
$result=$conn->query($sql3);


#Q4
$sql4="SELECT BookTitle, SUM(PenaltyFee) as totalfee
FROM book_loans
GROUP BY BookTitle
ORDER BY totalfee DESC;";

$result=$conn->query($sql4);

while($row= $result->fetch_assoc()){
    echo $row['BookTitle']." ".$row['totalfee']. "<br>";
}

?>