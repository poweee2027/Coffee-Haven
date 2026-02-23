<?php

session_start();

include('../database/connection.php');


if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin')
{
    header("Location: ./login.php");
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="/finalss/css/admin_index.css?v=<?php echo time(); ?>">
  <link rel="icon" type="image/png" sizes="192x192" href="../css/images/lastnalang.png">
  </head>
<body class="index_body">

<div class="bakgrawn">
<nav class="main_navigation">
    <div class="nav_logo">
        <img src="../css/images/lastnalang.png" class="logo">
    </div>
    <div class="containerr">
        <div class="nav_items">
        <a href="index.php?insert_coffee" class="" >Insert Product</a>
        <a href="index.php?view_products" >View Products</a>
        <a href="index.php?view_orders" >All Orders</a>
        <a href="index.php?users_list" >Users List</a>
        <a href="../logout.php" >Log-out</a>
        </div>
    </div>
</nav>


  <div class=" container insert">
    <?php
    if(isset($_GET['insert_coffee'])){
      include('insert_coffee.php');
    }?>
    </div>

    <div class="">
    <?php
    if(isset($_GET['view_products'])){
      include('view_products.php');
    }?>
    </div>

    <div class="">
    <?php
    if(isset($_GET['view_orders'])){
      include('view_orders.php');
    }?>
    </div>

    <div class="">
    <?php
    if(isset($_GET['users_list'])){
      include('users_list.php');
    }?>
    </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>