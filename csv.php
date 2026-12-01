<?php
include "db.php";
header("Content-type:text/csv");
header("Content-disposition:attachment; filename=project.csv");
$output=fopen("php://output","w");
fputcsv($output,array("project_name","project_description","status","start_date","end_date"));
$result=$conn->query("select * from project");
while($row=$result->fetch_assoc()){
    fputcsv($output,$row);
}
?>