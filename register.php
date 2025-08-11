<?php include "layouts/header.php"; ?>
<style>
  body{
    background-image: url('fondo.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
  }
  h2{
color:blue;
  }
  label{
color:blue;
  }
  .container {
    margin-top: 5%;
    width: 50%;
    background-color: #26262b9e;
    padding-top:2%;
    padding-bottom:2%;
    background-image: url('fondo.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    border-radius: 10px;
  }
  .btn-primary {
    background-color: #3a7db7ff;
}
  </style>

<div class="container">
<center><img src="logo.png" width="120" height="115"></a></center>
  <center><h2>Registro de Usuario</h2></center></br>
  <form class="form-horizontal" method="post" action="add_user.php">
    <div class="form-group">
      <label class="control-label col-sm-2 col-sm-offset-2" for="name">Nombre:</label>
	  
      <div class="col-sm-5">
        <input type="text" class="form-control" id="name" placeholder="Ingresa un nombre" name="name" required>
      </div>
    </div>
	<div class="form-group">
      <label class="control-label col-sm-2 col-sm-offset-2" for="email">Correo:</label>
	  
      <div class="col-sm-5">
        <input type="email" class="form-control" id="email" placeholder="Ingresa un correo" name="email" required>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-sm-2 col-sm-offset-2" for="pwd">Clave:</label>
      <div class="col-sm-5">          
        <input type="password" class="form-control" id="pwd" placeholder="Ingresa una clave" name="password" required>
      </div>
    </div>
	 <div class="form-group">
      <label class="control-label col-sm-2 col-sm-offset-2" for="number">Teléfono:</label>
      <div class="col-sm-5">
        <input type="text" class="form-control" id="number" placeholder="ingresa un número" name="number" required>
      </div>
    </div>
	 <div class="form-group">
      <label class="control-label col-sm-2 col-sm-offset-2" for="name">Dirección:</label>
	  
      <div class="col-sm-5">
        <textarea class="form-control" id="address" placeholder="Ingresa tu dirección" name="address" required></textarea>
      </div>
    </div>
    
    <div class="form-group">        
      <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-primary">Regístrate aquí</button>
      </div>
    </div>
  </form>
</div>

</body>
</html>
