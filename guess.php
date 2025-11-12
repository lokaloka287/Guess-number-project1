<!DOCTYPE html>
<html>
<body>
  <h1>Guess the number!</h1>
  <form method="POST">
    <input type="number" name="guess">
    <input type="submit" value="Try!">
  </form>
  <?php
    include 'function.php';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $number = $_POST['guess'];
      check_guess($number);
    }
  ?>
</body>
</html>
