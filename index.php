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
    <?php include_once "include/nav.php" ;?>

    <div class="container">
        <div class="row g-3 align-items-center">
            <div class="border border-primary p-2 my-5 mx-auto w-75">
                <?php
                    $nom='';
                    if(isset($_POST['ajouter'])){
                        $nom = $_POST['nom'];
                        $nationalite = $_POST['nationalite'];
                        $cin = $_POST['cin'];
                        $date = $_POST['date'];

                        $imageName = $_FILES['image']['name'];
                        $tmpName = $_FILES['image']['tmp_name'];

                        $folder = "uploads/";
                        if (!is_dir($folder)) {
                            mkdir($folder);
                        }



                        $imagePath = $folder . uniqid() . "_" . $imageName;

                        move_uploaded_file($tmpName, $imagePath);

                        if(!empty($nom) && !empty($nationalite) && !empty($cin) && !empty($date)){
                            $sqlstate = $connexion->prepare("INSERT INTO items VALUES(null,?,?,?,?,?)");
                            $sqlstate->execute([$nom,$nationalite,$cin,$date,$imagePath]);
                            header("Location: listecard.php");
                            exit;
                        }else{
                            ?>
                            <div class="alert alert-danger" role="alert">
                                complete les champ
                            </div>
                        <?php
                        }
                    }


?>
                <h3 class="my-3 rounded-3">Ajouter tache</h3>
                <form  method="post" enctype="multipart/form-data">
                        <div class="col-auto">
                            <input type="text" id="inputPassword6" class="form-control my-3" aria-describedby="nomHelpInline" placeholder="Entrer votre nom" name="nom" >
                            <select name="nationalite" >
                                <option value="maroc">maroc</option>
                                <option value="algeria">algeria</option>
                                <option value="spain">spain</option>
                                <option value="france">france</option>
                                <option value="usa">usa</option>
                                <option value="russia">russia</option>
                                <option value="palestine">palestine</option>
                                <option value="libia">libia</option>
                            </select>
                            <input type="text" id="inputPassword6" class="form-control my-3" aria-describedby="nomHelpInline" placeholder="Entrer votre NºCIN" name="cin" >
                            <input type="date" id="inputPassword6" class="form-control my-3" aria-describedby="nomHelpInline" placeholder="DATE DE NAISSANCE" name="date" >
                            <input type="file" name="image" class="form-control">

                        </div>
                        <div class="col-auto">
                            <input class='btn btn-primary rounded-3 my-2' type="submit" value="ajouter" name="ajouter">
                        </div>
                </form>
            </div>
        </div>
    </div>

<?php include_once "include/footer.php"; ?>
</body>
</html>
