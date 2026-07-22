<?php
include "db.php";
require "vendor/autoload.php";

$result=$conn->query("select* from users");

$pdf=new TCPDF();
$pdf->addPage();
$pdf->setFont('times','I',12);
$pdf->cell('0','10','User details','0','1','c');

$html='<table>
        <tr>
        <td>ID</td>
        <td>Name</td>
        <td>Email</td>
        <td>Age</td>
        <td>Balance</td>
        </tr>';

        while($row=$result->fetch_assoc()){

        $html.='<tr>
                <td>'.$row['id'].'</td>
                <td>'.$row['name'].'</td>
                <td>'.$row['email'].'</td>
                <td>'.$row['age'].'</td>
                <td>'.$row['balance'].'</td>
                </tr>';

        }

        $html.='</table>';

        $pdf->writeHTML($html,true,false,true,false,true,'c');
        $pdf->output('user.pdf','D');



?>