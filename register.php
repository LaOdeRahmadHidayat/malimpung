<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/login.css">
  <link rel="icon" href="image/logo.png">
  <title>Kelurahan Malimpung</title>
</head>

<body>
  <div class="wrapper">
    <div class="logo">
      <img src="image/logo.png" alt="">
    </div><br>
    <form class="p-3 mt-3" action="function.php" method="POST">
    <div class="form-field d-flex align-items-center">
        <span class="far fa-user"></span>
        <input type="text" name="nama" id="nama" placeholder="Nama">
      </div>
      <div class="form-field d-flex align-items-center">
        <span class="far fa-user"></span>
        <input type="text" name="username" id="username" placeholder="Username">
      </div>
      <div class="form-field d-flex align-items-center">
        <span class="fas fa-key"></span>
        <input type="password" name="password" id="password" placeholder="Password">
      </div>
      <button type="submit" class="btn mt-3" name="regis">Register</button>
    </form> 
    <div class="text-center">
      <center><a href="login.php" class="text-center">Login</a></center>
    </div>
  </div>



</body>

</html>