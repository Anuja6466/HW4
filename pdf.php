<?php
include "db.php";
 require "vendor/autoload.php";

 $result=$conn->query("select * from project");
 $pdf=new TCPDF();
 $pdf->AddPage();
 $pdf->setFont('times','I','12');
 $html='<table>
 <tr>
 <td>Project Name</td>
 <td>Project Description</td>
 <td>Status</td>
  <td>Start_date</td>
  <td>End_date</td>

 </tr>';

 while($row=$result->fetch_assoc()){
    $html.='<tr>
   <td>'.$row['project_name'].'</td>
   <td>'.$row['project_description'].'</td>
   <td>'.$row['status'].'</td>
   <td>'.$row['start_date'].'</td>
   <td>'.$row['end_date'].'</td>
   
   </tr>';
 }
   $html.='</table>';
   $pdf->writeHTML($html,true,false,true,false,'');
   $pdf->Output('project.pdf','D');
?>