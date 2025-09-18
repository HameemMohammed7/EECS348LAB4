<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Multiplication Table</title>
  <style>
    table {
      border-collapse: collapse;
    }
    td, th {
      border: 1px solid black;
      padding: 5px;
      text-align: center;
    }
  </style>
</head>
<body>
  <h1>Multiplication Table Generator</h1>
  <form method="post" action="">
    Enter a number: 
    <input type="number" name="num" min="1" required>
    <input type="submit" value="Generate">
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $num = intval($_POST["num"]);
      echo "<h2>Multiplication Table for $num</h2>";
      echo "<table>";
      for ($i = 1; $i <= $num; $i++) {
          echo "<tr>";
          for ($j = 1; $j <= $num; $j++) {
              echo "<td>" . ($i * $j) . "</td>";
          }
          echo "</tr>";
      }
      echo "</table>";
  }
  ?>
</body>
</html>