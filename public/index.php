<?php 
require_once("../config/db.php");
include("../includes/header.php");
?>
 <?php if(!isset($_SESSION['usuario'])): ?>
      <?php header("Location: login.php");?>
       <?php endif; ?>
    <section class="hero">
      <h2>Bem-vindo à Minha Loja</h2>
      <p>Encontre produtos incríveis com ótimos preços.</p>
      <p><a class="btn" href="produtos.php">Ver produtos</a></p>
    </section>


<?php include("../includes/footer.php"); ?>

