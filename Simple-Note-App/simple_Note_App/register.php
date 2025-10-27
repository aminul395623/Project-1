<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>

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
            <form action="register.php" method="POST">
              <div class="mt-2">
                    <label class="form-label">Email</label>
                    <input type="text"class="form-control" name="user_emali">
              </div>

              <div class="mt-4">
                    <label class="form-label">Password</label>
                    <input type="password"class="form-control" name="user_password">
              </div>

              <div class="mt-4">
                    <button class="btn btn-succes" name="">Loging</button>
              </div>
            </form>
            <h5>Not hane account? <a href="index.php"></a> Register</h5>
          </div>
          <div class="col-4">
          </div>
        </div>
      </div>
  </body>
</html>

</body>
</html>