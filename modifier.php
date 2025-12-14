<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/style.css">
    <title>Document</title>
</head>
<body>
    
    <?php
    if(!isset($_POST['id'])){
        header('location:listecard.php');
        exit;
    }
        require_once "include/database.php";
        require_once "include/nav.php";
        $id=$_POST['id'];
        $sqlstate=$connexion->prepare('SELECT * FROM items WHERE ID=?');
        $sqlstate->execute([$id]);
        $item=$sqlstate->fetch(PDO::FETCH_OBJ);
        if(isset($_POST['Modifier'])){
                        $nom = $_POST['nom'];
                        $nationalite = $_POST['nationalite'];
                        $cin = $_POST['cin'];
                        $date = $_POST['date'];

                        $imagePath = $item->image;
                        if(!empty($_FILES['image']['name'])){
                            $folder = "uploads/";
                            if(!is_dir($folder)){
                                mkdir($folder);
                            }
                            $imagePath = $folder . uniqid() . "_" . $_FILES['image']['name'];
                            move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
                        }


            if(!empty($nom)&& !empty($cin)){
                $sqlstate = $connexion->prepare('UPDATE items SET NOM=?,NATIONALITE=?,CIN=?,DATEE=?,image=? WHERE ID=? ');
                $RESULT = $sqlstate->execute([$nom,$nationalite,$cin,$date,$imagePath,$id]);
                if($RESULT == true){
                    header('location:listecard.php');
                    exit;
                }
            }
            
        }
    ?>

        <div class="row g-3 align-items-center">
            <div class="border border-primary p-2 my-5 mx-auto w-75">

                <h3 class="my-3 rounded-3">Modifier tache</h3>
                <form  method="post" enctype="multipart/form-data">
                        <div class="col-auto">
                            <input type="hidden" name="id" value="<?= $item->ID ?>">
                            <input type="text" id="inputPassword6" class="form-control my-3" aria-describedby="nomHelpInline" placeholder="Entrer votre nom" name="nom" value="<?= $item->NOM ?>">
                            <select name="nationalite" >
                                <option value="<?= $item->NATIONALITE ?>"><?= $item->NATIONALITE ?></option>
                                <option value="maroc">maroc</option>
                                <option value="algeria">algeria</option>
                                <option value="spain">spain</option>
                                <option value="france">france</option>
                                <option value="usa">usa</option>
                                <option value="russia">russia</option>
                                <option value="palestine">palestine</option>
                                <option value="libia">libia</option>
                            </select>
                            <input type="text" id="inputPassword6" class="form-control my-3" aria-describedby="nomHelpInline" placeholder="Entrer votre NºCIN" name="cin" value="<?= $item->CIN ?>">
                            <input type="date" id="inputPassword6" class="form-control my-3" aria-describedby="nomHelpInline" placeholder="DATE DE NAISSANCE" name="date" value="<?= $item->DATEE ?>">
                            <input type="file" name="image" class="form-control">

                        </div>
                        <div class="col-auto">
                            <input class='btn btn-primary rounded-3 my-2' type="submit" value="Modifier" name="Modifier">
                        </div>
                </form>
    </div>
</div>
<?php include_once "include/footer.php"; ?>
</body>
</html>
