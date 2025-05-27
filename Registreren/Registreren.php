<?php

require "../connectie.php";

$db = new DB();
$pdo = $db->getPDO();

if($_SERVER["REQUEST_METHOD"] == "POST"){
$username = $_POST["Username"];
$email = $_POST["email"];
$password = $_POST["pass"];

$db->Registreren($username,$email,$password);

}



?>

<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SV Diemen</title>
  <link rel="stylesheet" href="../style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
</head>
<body>
  <nav class="navbar">
    <img src="/afbeeldingen/DiemenLogo.jpg" alt="DiemenLogo" href="homepagina.html" width="100px">
    <a href="#" class="logo">SV Diemen</a>
    <span class="menu-toggle" onclick="toggleMenu()">☰</span>
      </a>
    <ul id="nav-links">
      <li><a href="homepagina.html">Home</a></li>
      <li><a href="nieuws.html">Nieuws</a></li>
      <li><a href="over.html">Over</a></li>
      <li><a href="agenda.html">Agenda</a></li>
      <li><a href="uitslagen.html">Uitslagen</a></li>
      <li><a href="contact.html">Contact</a></li>
        <li><a href=".//">Login/Aanmelden</a></li>
    </ul>
  </nav> <br/>

    <H1 id="H1aanmelden">Registreren</H1>
    <form method="post">
<table>
    <td>
        <label for="Username"> Naam: </label>
    </td>
    <td>
                <input type="text" name="Username" id="Username"  placeholder="John Pork" required>
    </td>
</tr>
<tr>
    <td>
        <label for="email"> Email: </label>
    </td>
    <td>
    <input type="email" name="email" id="email" placeholder="Johnpork@hotmail.com" required>
    </td>
</tr>
<tr>
    <td>
        <label for="pass"> Password: </label>
    </td>
    <td>
    <input type="password" name="pass" id="pass" placeholder="*********" required>
    </td>
</tr>
<tr>
    <td>
        <label for="knop"></label>
    </td>
    <td> 
       <input type="submit" name="knop" value="Registreer" id="Knop">
       <a href="../Login/Login.php"><input type="button" name="knop" value="Log in" id="Knop2"></a>
    </td>
</tr>

</table>

</form>
<script>
  let Inlogknop = $("#Knop");
  let   Inlogknop2 = $("#Knop");
  let url = window.location.href;

  Inlogknop.addEventListener("Click", ()=>{
    if(url == "http://localhost/Login/users.php#"){
        window.location.href = ""
    }
  })

</script>
</body>
  <style>

    

form{
    display: block;
}

input{
    display: inline-block;
    margin: 0.25%;
}
    input[type = 'submit']{
        justify-self: center;
        display: block;
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 15px;
        transition: 0.3s ease-in-out;
    }
    :hover[type="submit"] {
scale: 1.05;
}
  </style>
</html>



