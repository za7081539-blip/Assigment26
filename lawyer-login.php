<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Lawyer Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="signup.css">
</head>

<body>

    <?php include('navbar.php') ?>

    <div class="form-wrapper">

        <form class="signup-form">
            <h2>Lawyer Log-in</h2>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" placeholder="Email" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" placeholder="Password" required>
            </div>

            <button type="submit" class="submit-btn">Login</button>

            <p style="text-align: center; margin-top: 20px; font-size: 14px;">
            Don't have an account?
            <a href="lawyer-signup.php" style="color: #27548A; text-decoration: none; font-weight: 500;">
                Sign Up
            </a>
        </p>
        </form>
    </div>

    <?php include('footer.php') ?>
</body>
</html>