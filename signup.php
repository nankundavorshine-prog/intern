<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>singup</title>
</head>

<body>
    <div class="box">
        <div class="title-box">
            <img src="logo.png" alt="Facebook">
            <p>Facebook helps you connect and share with the people in your
                life.
            </p>
        </div>
        <div class="form-box">
            <form method="POST" action="">

                <input type="text" name="firstname" placeholder="First Name" required>

                <input type="text" name="lastname" placeholder="Last Name" required>

                <input type="number" name="phonenumber" placeholder="Phone Number" required>

                <input type="email" name="email" placeholder="Email address" required>

                <input type="password" name="password" placeholder="Password" required>

                <button type="submit" name="signup">Sign up</button>
                <a href="">Already have an account</a>
            </form>
            <hr>
            <div class="create-btn">
                <a href="login.html">Login</a>
            </div>
        </div>
    </div>
</body>

</html>