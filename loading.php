<?php
require 'prevents/index.php';

if (isset($_GET['page']) AND !empty($_GET['page'])) {
    

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SG | Chargement</title>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
</head>
<body>
    <div align="center" style="margin-top:15%;">
      <img src="assets/img/loading.gif" alt="" width="70" height="70">
    </div>
    <meta http-equiv="refresh" content="5;URL=<?= $_GET['page'] ?>.php">
    </body>
</html>
<?php
}
?>