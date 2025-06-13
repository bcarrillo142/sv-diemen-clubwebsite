<?php
require "../connectie.php";

$db = new DB();
$pdo = $db->getPDO();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["Username"];
  $email = $_POST["email"];
  $password = $_POST["pass"];

  $db->Registreren($username, $email, $password);
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SV Diemen</title>
  <link rel="stylesheet" href="../style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
    crossorigin="anonymous"></script>
  <style>
    .navbar img {
      vertical-align: middle;
    }

    form {
      margin: 0 auto;
      padding: 20px;
      width: fit-content;
    }

    table, td {
      border: none !important;
      border-collapse: collapse;
    }

    td {
      padding: 10px;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 250px;
      padding: 8px;
      border-radius: 4px;
      border: none;
      background-color: #f0f0f0;
      outline: none;
    }

    #Knop,
    #Knop2 {
      display: inline-block;
      padding: 10px 20px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 15px;
      transition: 0.3s ease-in-out;
      text-align: center;
    }

    #Knop:hover,
    #Knop2:hover {
      background-color: #0056b3;
      scale: 1.05;
    }

    #Knop2 {
      text-decoration: none;
      margin-left: 15px;
    }

    #H1aanmelden {
      text-align: center;
      margin-top: 40px;
      color: #333;
      font-size: 32px;
    }
  </style>
</head>

<body>
  <nav class="navbar">
    <a href="homepagina.html">
      <img src="/afbeeldingen/DiemenLogo.jpg" alt="DiemenLogo" width="100px">
    </a>
    <a href="#" class="logo">SV Diemen</a>
    <span class="menu-toggle" onclick="toggleMenu()">☰</span>
    <ul id="nav-links">
      <li><a href="homepagina.html">Home</a></li>
      <li><a href="nieuws.html">Nieuws</a></li>
      <li><a href="over.html">Over</a></li>
      <li><a href="agenda.html">Agenda</a></li>
      <li><a href="uitslagen.html">Uitslagen</a></li>
      <li><a href="contact.html">Contact</a></li>
      <li><a href=".//">Login/Aanmelden</a></li>
    </ul>
  </nav>

  <h1 id="H1aanmelden">Registreren</h1>

  <form method="post" id="form">
    <table>
      <tr>
        <td><label for="Username">Naam:</label></td>
        <td><input type="text" name="Username" id="Username" placeholder="John Pork" required></td>
      </tr>
      <tr>
        <td><label for="email">Email:</label></td>
        <td><input type="email" name="email" id="email" placeholder="Johnpork@hotmail.com" required></td>
      </tr>
      <tr>
        <td><label for="pass">Wachtwoord:</label></td>
        <td><input type="password" name="pass" id="pass" placeholder="*********" required></td>
      </tr>
      <tr>
        <td></td>
        <td>
          <input type="submit" name="knop" value="Registreer" id="Knop">
          <a href="../Login/Login.php" id="Knop2">Log in</a>
        </td>
      </tr>
    </table>
  </form>
</body>
</html>
