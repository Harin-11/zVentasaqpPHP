<?php
    class DB{
        public function conectar(){
            $url='mysql:host=localhost;dbname=ventasdbaqp;charset=utf8mb4';
            $user='root';
            $password='';
            $cn=new PDO($url, $user, $password);
            $cn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $cn->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
            return $cn;
        }
    }
?>