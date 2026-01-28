<?php
include 'config/config.php';

$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8";

$pdo = new PDO($dsn, $dbUser, $dbPass);

$sql = "SELECT HAVE.ID
        ,HAVE.RollerCoaster
        ,HAVE.Park
        ,HAVE.Country
        ,HAVE.TopSpeed
        ,HAVE.Height
        ,HAVE.YearOfConstruction
        ,DATE_FORMAT(HAVE.YearOfConstruction, '%d-%m-%Y') AS YOFC
        FROM HoogsteAchtbaanVanEuropa AS HAVE 
    ORDER BY HAVE.Height DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute();

$result = $stmt->fetchAll(PDO::FETCH_OBJ);

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
  <body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <h2><u>Hoogste achtbanen van Europa</u></h2>
            </div>
        </div>

      <div class="row justify-content-center my-3">
          <div class="col-md-10">
              <a href="create.php" class="btn btn-primary">
                  <i class="bi bi-plus-square"></i> Add New Roller Coaster
              </a>
          </div>
      </div>

        <div class="row justify-content-center">
            <div class="col-md-10">
          <table class="table table-hover text-center">
            <thead>
                <th>RollerCoaster</th>
                <th>Park</th> 
                <th>Country</th>
                <th>TopSpeed</th>
                <th>Height</th>
                <th>YearOfConstruction</th>
                <th>Update</th>
                <th>Delete</th>
            </thead>
            <tbody>
                <?php foreach ($result as $RollerCoaster): ?>
                <tr>
                    <td><?= $RollerCoaster->RollerCoaster ?></td>
                    <td><?= $RollerCoaster->Park ?></td>
                    <td><?= $RollerCoaster->Country ?></td>
                    <td><?= $RollerCoaster->TopSpeed ?></td>
                    <td><?= $RollerCoaster->Height ?></td>
                    <td><?= $RollerCoaster->YOFC ?></td>
                    
                    <td class="text-center">
                        <a href="update.php?id=<?= $RollerCoaster->ID ?>">
                            <i class="bi bi-pencil-square text-success"></i>
                        </a>
                    </td>

                    <td class="text-center">
                        <a href="delete.php?id=<?= $RollerCoaster->ID ?>">
                            <i class="bi bi-x-square text-danger"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
          </table>
            </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" 
            crossorigin="anonymous"></script>
  </body>
</html>