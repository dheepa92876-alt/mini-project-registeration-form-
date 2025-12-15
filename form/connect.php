<?php
$a=$_POST['n'];
$b=$_POST['a'];
$c=$_POST['b'];
$d=$_POST['c'];
$e=$_POST['d'];
$f=$_POST['f'];
$g=$_POST['g'];
$con= mysql_connect('localhost','root','');
mysql_select_db("scee");
mysql_query("insert into sce(n,a,b,c,d,f,g)
values('$a','$b','$c','$d','$e','$f','$g')");
echo ("Registration Successful");
include("register.php");
mysql_close($con);
?>