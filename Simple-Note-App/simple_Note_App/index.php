<?php


if(isset($_POST['submit'])){
  $user_first_name = $_POST['user_first_name'];
  $user_last_name = $_POST['user_last_name'];
  $user_emali = $_POST['user_emali'];
  $user_password = $_POST['user_password'];
  $user_password_again = $_POST['user_password_again'];

  if(empty($user_first_name)){
    $empmsg_firstname = 'File up this faild.';

  }
}
?>

<html>
  <head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  </head>
  <body>
      <div class="container">
        <div class="row">
          <div class="col-4">
          </div>
          <div class="col-4"style="margin: top 50px;">
            <form action="index.php" method="POST">
                <div class="mt-2">
                    <label class="form-label">First Name</label>
                    <input type="text"class="form-control" name="user_first_name">
                     echo empmsg_firstname;
                </div>

              <div class="mt-2">
                    <label class="form-label">Last Name</label>
                    <input type="text"class="form-control" name="user_last_name">
              </div>

              <div class="mt-2">
                    <label class="form-label">Email</label>
                    <input type="text"class="form-control" name="user_emali">
              </div>

              <div class="mt-4">
                    <label class="form-label">Password</label>
                    <input type="password"class="form-control" name="user_password">
              </div>
              <div class="mt-4">
                    <label class="form-label">Password Again</label>
                    <input type="password"class="form-control" name="user_password_again">
              </div>
              
              <div class="mt-4">
                    <button class="btn btn-succes" name="">Submit</button>
              </div>
            </form>
            <h5>Have an account? <a href="register.php"></a> Loging</h5>
          </div>
          <div class="col-4">
          </div>
        </div>
      </div>
  </body>
</html>