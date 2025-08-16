<?php

include './INC/conn.php';
include './INC/form.php';
include './INC/select.php';

mysqli_free_result($result); 
mysqli_close($conn); 






// echo '<pre>';
// print_r($users);
// echo '</pre>';


?>

<?php include_once './parts/header.php';?>

<div class="cont">







<div class="position-relative  text-center">
    <div class="col-md-5 p-lg-5 mx-auto my-5" data--h-bstatus="0OBSERVED">
      <h1 class="display-4 fw-normal" data--h-bstatus="0OBSERVED">Win with MRX</h1>
      <p class="lead fw-normal" data--h-bstatus="0OBSERVED">Day left for registration</p>
      <h3 id="countDown"></h3>
      <a class="btn btn-outline-secondary" href="#" data--h-bstatus="0OBSERVED">Hurry up !</a>
    </div>

  </div>

<form class="mt-5" action="index.php" method="post">
    <h3 class="text-center">Please Enter your information</h3>


    <div class="position-relative  text-center bg-light" data--h-bstatus="0OBSERVED">
    <div class="col-md-5 p-lg-5 mx-auto my-5" data--h-bstatus="0OBSERVED">

    <div class="mb-3">
        <label for="firstname" class="form-label">First Name:</label>
        <input type="text" name="firstname" value="<?php echo $firstname ?>" class="form-control" id="firstname" aria-describedby="firstNameHelp">
        <div id="firstNameHelp" class="error"><?php echo $erros['FirstnameError']; ?></div>
    </div>

    <div class="mb-3">
        <label for="lastname" class="form-label">Last Name:</label>
        <input type="text" name="lastname"  value="<?php echo $lastname ?>"  class="form-control" id="lastname" aria-describedby="lastNameHelp">
        <div id="lastNameHelp" class="error"><?php echo $erros['lastnameError']; ?></div>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email address:</label>
        <input type="text" name="email"  value="<?php echo $email ?>"  class="form-control" id="email" aria-describedby="emailHelp">
        <div id="emailHelp" class="error"><?php echo $erros['emailError']; ?></div>
    </div>

    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
</form>

</div>

<br>

<div class="loaderCont">


<div id="loader">
	<canvas id="circularLoader" width="200" height="200"></canvas>
</div>

</div>

<!-- Button trigger modal -->
  <div class="d-grid gap-2 col-6 mx-auto">


<button type="button" id="winner" class="btn btn-primary"  data-bs-toggle="modal" data-bs-target="#mymodal">
  Choose winner
</button>

</div>
<!-- Modal -->
<div class="modal fade" id="mymodal" tabindex="-1" aria-labelledby="mymodal" aria-hidden="true">
  <div class="modal-dialog" class="modal-dialog-center" >
    <div class="modal-content">
      <div class="modal-header">
        The winner is :
      </div>
      <div class="modal-body">
    <?php foreach($users as $user) : ?>

        <h1 class="modal-title" class="display-3 text-center"  id="mymodal">The winner in the competition is   <?php echo htmlspecialchars($user['FirstName']) . ' ' . htmlspecialchars($user['LastName'])?>  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

         <?php endforeach; ?>
      </div>
     
    </div>
  </div>
</div>

















<div class="row" mb-5 pb-5 id="row">
    

  <div class="col-sm-6" mt-5>
    <div class="card my-2 bg-light">
      <div class="card-body">
        <h5 class="card-title"></h5>
        <p class="card-text"> <?php echo htmlspecialchars($user['Email']) ?> </p>
      </div>
    </div>
  </div>

   








<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="./JS/main.js"></script>
<script src="./JS/loader.js"></script>

</body>
</html>
