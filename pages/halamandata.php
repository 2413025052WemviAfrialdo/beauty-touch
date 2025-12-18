<?php
session_start();
if (empty($_SESSION['username']) || $_SESSION['role'] != 'admin'){
  header("Location:  /beautytouch/login.php");
} ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Pelanggan | Beauty Touch</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="data-container">
    <h2>Data Admin Beauty Touch</h2>
    <table>
      <tr>
        <th>No</th>
        <th>Nama </th>
        <th>No telfn</th>
      </tr>
      <tr>
        <td>1</td>
        <td>Wemvi Afrialdo</td>
        <td>085280513096</td>
      </tr>
      <tr>
        <td>2</td>
        <td>Siti nur aida</td>
        <td>089765242564</td>
      </tr>
      <tr>
        <td>3</td>
        <td>Nelen </td>
        <td>086267254527</td>
    </table>
    <div class="btn-group">
      <a href="../logout.php" class="btn logout">Logout</a>
    </div>
  </div>
</body>
</html>
