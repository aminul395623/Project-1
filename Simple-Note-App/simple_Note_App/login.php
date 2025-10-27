<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Loging</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <!-- Button to open the modal login form -->
<button onclick="document.getElementById.style.display='block'">Login</button>

  <!-- Modal Content -->
  <form class="modal-content animate" action="/action_page.php">
    <div class="imgcontainer">
    </div>

    <div class="container">
      <label for="username"><b>Username</b></label>
      <input type="text" placeholder="Enter Username" name="username" required><br>

      <label for="password"><b>Password</b></label>
      <input type="password" placeholder="Enter Password" name="password" required><br>

      <button type="submit">Login</button><br>
      <label>
        <input type="checkbox" checked="checked" name="remember"> Remember me</label><br>
    </div>

    <div class="container" style="background-color:#f1f1f1">
      <button type="button" onclick="document.getElementById.style.display='none'"
       class="cancelbtn">Cancel</button><br>
      <span class="pssword">Forgot <a href="#">password?</a></span>
    </div>
  </form>
</div>
</body>
</html>