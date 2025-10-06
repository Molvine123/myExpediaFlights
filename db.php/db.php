<?php
  session_start();
  $sql="";

  class db {
      // servername, databasename, username, password, characterset
      private $servername;
      private $databasename;
      private $username;
      private $password;
      private $characterset;
      //PDO - PHP Database Object

      // connect to the database
      function connect(){
           $this->servername="localhost";
           $this->databasename="expedia_flights";
           $this->username="root";
           $this->password="";
           $this->charset="utf8mb4";
           try{
               $dsn="mysql:host=".$this->servername.";dbname=".$this->databasename.";charset=".$this->charset;
               $pdo=new PDO($dsn,$this->username,$this->password);
               $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
               return $pdo;
           }catch(PDOException $e){
               echo "Connection failed".$e->getMessage();
           }
        }

        function getdata($sql){
            return $this->connect()->query($sql);
        }

        function getJSON($sql){
            $rst=$this->getdata($sql);
            return json_encode($rst->fetchAll(PDO::FETCH_ASSOC));
        }
    }



?>