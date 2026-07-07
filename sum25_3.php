<?php
    $server = "localhost";
    $user = "root";
    $password = "";
    $dbname = "sundarban";
    $port = 3306;

    //Create connection
    $conn = new mysqli($server, $user, $password, $dbname, $port);

    //Check connection
    if($conn->connect_error){
        die("Connection failed: " . $conn->connect_error);
    }

    #Q1
    $sql1= "SELECT CatagoryName, SUM(Revenue) as total
FROM sales_dat
GROUP by CatagoryID;";


$result= $conn->query($sql1);

while($row= $result->fetch_assoc()){
    echo $row['CatagoryName'] ." ". $row['total'] ."<br>";
}




#Q2
$sql2= "UPDATE sales_dat
SET CatagoryName='Low Performing'
where Revenue<40000;";
$result= $conn->query($sql2);



#Q3
$sql3="Update sales_dat
SET Revenue=Revenue+Revenue*0.1
WHERE Revenue>70000;";

$result= $conn->query($sql3);



#Q4
$sql4="Select * from sales_dat;";
$result=$conn->query($sql4);


$e_rev=0;
$f_rev=0;
$l_rev=0;
$e_count=0;
$f_count=0;
$l_count=0;

$e_avg=0.0;
$f_avg=0.0;
$l_avg=0.0;

while($row= $result->fetch_assoc()){

    if($row['CatagoryName']=='Electronics'){
        $e_count++;
        $e_rev=$e_rev + $row['Revenue'];
    }

     elseif($row['CatagoryName']=='Furniture'){
        $f_count++;
        $f_rev=$f_rev + $row['Revenue'];
    }

     elseif($row['CatagoryName']=='Low Performing'){
        $l_count++;
        $l_rev=$l_rev + $row['Revenue'];
    }

}
$e_avg= $e_rev/$e_count;
$f_avg=$f_rev/$f_count;
$l_avg=$l_rev/$l_count;


//  Againnn Run it Must*****
$result=$conn->query($sql4);

While($row= $result->fetch_assoc()){

if($row['CatagoryName']=='Electronics'){
    if($row['Revenue'] > $e_avg){

        echo $row['ProductName'] ." ". $row['CatagoryName']." Top Seller <br>";
    }
    else{
        echo $row['ProductName'] ." ". $row['CatagoryName']." Regular Seller <br>";

    }
}



if($row['CatagoryName']=='Furniture'){
    if($row['Revenue'] > $f_avg){

        echo $row['ProductName'] ." ". $row['CatagoryName']." Top Seller <br>";
    }
    else{
        echo $row['ProductName'] ." ". $row['CatagoryName']." Regular Seller <br>";

    }
}




if($row['CatagoryName']=='Low Performing'){
    if($row['Revenue'] > $l_avg){

        echo $row['ProductName'] ." ". $row['CatagoryName']." Top Seller <br>";
    }
    else{
        echo $row['ProductName'] ." ". $row['CatagoryName']." Regular Seller <br>";

    }
}
}

?>