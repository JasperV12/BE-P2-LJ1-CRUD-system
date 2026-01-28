<?php
include 'config/config.php';

$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8";
$pdo = new PDO($dsn, $dbUser, $dbPass);

if (isset($_POST['submit'])) {
    $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    $sql = "UPDATE HoogsteAchtbaanVanEuropa 
            SET RollerCoaster = :rollerCoaster,
                Park = :park,
                Country = :country,
                TopSpeed = :topSpeed,
                Height = :height,
                YearOfConstruction = :yearOfConstruction
            WHERE Id = :id";

    $statement = $pdo->prepare($sql);
    $statement->bindValue(':rollerCoaster', $_POST['naamAchtbaan'], PDO::PARAM_STR);
    $statement->bindValue(':park', $_POST['naamPretpark'], PDO::PARAM_STR);
    $statement->bindValue(':country', $_POST['land'], PDO::PARAM_STR);
    $statement->bindValue(':topSpeed', $_POST['topsnelheid'], PDO::PARAM_INT);
    $statement->bindValue(':height', $_POST['hoogte'], PDO::PARAM_INT);
    $statement->bindValue(':yearOfConstruction', $_POST['bouwjaar'], PDO::PARAM_STR);
    $statement->bindValue(':id', $_POST['id'], PDO::PARAM_INT);
    $statement->execute();

    $display = 'flex';
    header('Refresh:3; url=index.php');
} else {
    if (isset($_GET['id'])) {
        $sql = "SELECT * FROM HoogsteAchtbaanVanEuropa WHERE Id = :id";
        $statement = $pdo->prepare($sql);
        $statement->bindValue(':id', $_GET['id'], PDO::PARAM_INT);
        $statement->execute();
        $result = $statement->fetch(PDO::FETCH_OBJ);
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Roller Coaster</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-6">
            <h3 class="text-primary">Update the roller coaster details:</h3>
        </div>
    </div>

    <div class="row justify-content-center" style="display: <?= $display ?? 'none'; ?>;">
        <div class="col-6">
            <div class="alert alert-success text-center" role="alert">
                De gegevens zijn geupdate. U wordt teruggestuurd naar de index-pagina.
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-6">
            <form action="update.php" method="POST">
                <div class="mb-3">
                    <label for="inputNaamAchtbaan" class="form-label">Roller Coaster Name:</label>
                    <input type="text" 
                           name="naamAchtbaan" 
                           class="form-control" 
                           id="inputNaamAchtbaan" 
                           placeholder="Enter the name of the roller coaster"
                           value="<?= $_POST['naamAchtbaan'] ?? $result->RollerCoaster ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label for="inputNaamPretpark" class="form-label">Park Name:</label>
                    <input type="text" 
                           name="naamPretpark" 
                           class="form-control" 
                           id="inputNaamPretpark" 
                           placeholder="Enter the name of the park"
                           value="<?= $_POST['naamPretpark'] ?? $result->Park ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label for="inputLand" class="form-label">Country:</label>
                    <input type="text" 
                           name="land" 
                           class="form-control" 
                           id="inputLand" 
                           placeholder="Enter the name of the country"
                           value="<?= $_POST['land'] ?? $result->Country ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label for="inputTopsnelheid" class="form-label">Top Speed:</label>
                    <input type="number" 
                           name="topsnelheid" 
                           class="form-control" 
                           id="inputTopsnelheid" 
                           placeholder="Enter the top speed"
                           min="0" max="255"
                           value="<?= $_POST['topsnelheid'] ?? $result->TopSpeed ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label for="inputHoogte" class="form-label">Height:</label>
                    <input type="number" 
                           name="hoogte" 
                           class="form-control" 
                           id="inputHoogte" 
                           placeholder="Enter the height"
                           min="0" max="255"
                           value="<?= $_POST['hoogte'] ?? $result->Height ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label for="inputBouwjaar" class="form-label">Year of Construction:</label>
                    <input type="date" 
                           name="bouwjaar" 
                           class="form-control" 
                           id="inputBouwjaar"
                           value="<?= $_POST['bouwjaar'] ?? $result->YearOfConstruction ?? '' ?>">
                </div>

                <input type="hidden" name="id" value="<?= $_POST['id'] ?? $result->Id ?? '' ?>">

                <div class="d-grid gap-2">
                    <button type="submit" name="submit" class="btn btn-primary btn-lg mt-2">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row justify-content-center mt-3">
        <div class="col-6">
            <a href="index.php">
                <i class="bi bi-arrow-left-square-fill text-danger" style="font-size: 1.5em;"></i>
            </a>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>
