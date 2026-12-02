<?php
$pagbati = "Welcome! Browse for Our Latest Series!";

$products = "Blind Box";
$reg_price = 600;
$offer_price = 600;
$saving = 200;

$offer = [$products, 3, $reg_price, $offer_price, $saving];



?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>The Skullpanda Store</title>
  </head>
  <body>
    <div class = "square">
        <h1>The Skullpanda Store</h1>
        <a href="index.php">Home</a> | 
        <a href="candy.php">Candy</a> | 
        <a href="about.php">About</a> | 
        <a href="contact.php">Contact</a>
    </div>
    <h2><?php echo $pagbati; ?> As we offer only the best!</h2>

    <h3>New Release Deal</h3>
    
    <table>
      <tr>
      <th>Deals</th>
      <th>Prices</th>
      </tr>
      <tr>
      <td><?php echo $products; ?></td>
      <td><?php echo $offer_price; ?></td>
      </tr>
      <tr>
      <td><?php echo $products; ?> 2</td>
      <td><?php echo $offer_price; ?></td>
      </tr>
      <tr>
      <td><?php echo $products; ?> 3</td>
      <td><?php echo $offer_price; ?></td>
      </tr>
      <tr>
      <td><?php echo $products; ?> 4</td>
      <td><?php echo $offer_price; ?></td>
      </tr>
      <tr>
      <td><?php echo $products; ?> 5</td>
      <td><?php echo $offer_price; ?></td>
      </tr>
    </table>



  </body>
</html>