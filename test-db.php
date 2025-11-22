<?php
   $host = "todo-list-server.mysql.database.azure.com";
   $username = "oxagiqhqxw";
   $password = "PASSWORD-KAMU";
   $database = "todo-list-database";
   
   echo "Testing connection...<br>";
   $conn = mysqli_connect($host, $username, $password, $database);
   
   if ($conn) {
       echo "✅ Connected successfully!";
       mysqli_close($conn);
   } else {
       echo "❌ Connection failed: " . mysqli_connect_error();
   }
   ?>