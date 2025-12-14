<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    

<?php include_once "include/database.php"; ?>
<?php include_once "include/nav.php"; ?>

<div class="container my-5">
    <div class="row justify-content-center">

        
        <?php
            $sqlState= $connexion->query("SELECT * FROM items");
            $items=$sqlState->fetchAll(PDO::FETCH_OBJ);
?>
        <?php 
            foreach($items as $key =>$item){
                ?>
                <div class="card mb-4" style="max-width: 540px;">
                <div class="row g-0">
                    <div class="col-md-4 d-flex align-items-center">
                    <img src="<?php echo $item->image ?>" class="img-fluid card-img-top img-fixed" alt="">
                    </div>
                    <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title text-center fw-bold mb-3"><?php echo $item->NOM?></h5>
                        <p class="card-text">NATIONALITE :<?php echo $item->NATIONALITE?></p>
                        <p class="card-text">NºCIN :<?php echo $item->CIN?></p>
                        <p class="card-text">DATE DE NAISSANCE :<?php echo $item->DATEE?></p>
                        <form  method="post">
                            <input type="hidden" name="id" value="<?php echo $item->ID ?>">
                            <input formaction="modifier.php" type="submit" value="&#9998;" name="modifier">
                            <input formaction="supprimer.php" type="submit" value="&#9746;" name="supprimer">
                        </form>
                    </div>
                    </div>
                </div>
                </div>
        <?php
            }
        ?>
    </div>
</div>
<?php include_once "include/footer.php"; ?>
</body>
</html>