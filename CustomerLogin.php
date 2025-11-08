<?php
session_start();
include("connection.php");

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if (!empty($email) && !empty($password)) {
        // Remove any email validation - accept any text
        $sql = "SELECT * FROM customer_register WHERE email='$email' AND password='$password'";
        $result = mysqli_query($conn, $sql);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            // Set all session variables
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['address'] = $user['address'];
            $_SESSION['gender'] = $user['gender'];
            $_SESSION['contact'] = $user['contact'];
            $_SESSION['profileImage'] = $user['profile_Image'];
            
            echo '<script>alert("Login successful!")</script>';
            echo '<script>location.replace("./index.php");</script>';
        } else {
            echo '<script>alert("Invalid email or password")</script>';
        }
    } else {
        echo '<script>alert("Please fill all fields")</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fabchain - Your Fabrics Marketplace</title>
    <link rel="stylesheet" href="./CustomerLogin.css">
</head>

<body>
    <section>
        <div class="form-box">
            <div class="form-value">
                <form method="POST" action="">
                    <h2>Customer Login</h2>

                    <div class="inputbox">
                        <input type="text" id="email" name="email" required autocomplete="off">
                        <label for="email">E-mail</label>
                    </div>

                    <div class="inputbox">
                        <ion-icon name="eye" id="togglePassword"></ion-icon>
                        <input type="password" id="password" name="password" required autocomplete="off">
                        <label for="password">Password</label>
                    </div>

                    <div class="checkbox">
                        <label for="remember-checkbox">
                            <input type="checkbox" id="remember-checkbox">
                            Remember me
                        </label>
                    </div>

                    <div class="forget">
                        <a href="forgetPassword.php">Forget Password</a>
                    </div>

                    <button type="submit" name="submit">Login</button>

                    <div class="register">
                        <p>Don't have an account? <a href="./CustomerRegister.php">Register now</a></p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        // Handle label animation
        function handleLabel(label, input) {
            if (input.value !== '') {
                label.classList.add('active');
            } else {
                label.classList.remove('active');
            }
        }

        const inputFields = document.querySelectorAll('.inputbox input');
        inputFields.forEach(inputField => {
            const label = inputField.nextElementSibling;
            inputField.addEventListener('input', () => {
                handleLabel(label, inputField);
            });
            handleLabel(label, inputField);
        });

        // Password visibility toggle
        const passwordInput = document.getElementById("password");
        const togglePasswordIcon = document.getElementById("togglePassword");

        togglePasswordIcon.style.display = "none";

        passwordInput.addEventListener("input", function () {
            if (passwordInput.value.length > 0) {
                togglePasswordIcon.style.display = "inline";
            } else {
                togglePasswordIcon.style.display = "none";
            }
        });

        function togglePasswordVisibility(input, toggleIcon) {
            if (input.type === "password") {
                input.type = "text";
                toggleIcon.setAttribute("name", "eye-off");
            } else {
                input.type = "password";
                toggleIcon.setAttribute("name", "eye");
            }
        }

        togglePasswordIcon.addEventListener("click", function () {
            togglePasswordVisibility(passwordInput, togglePasswordIcon);
        });
    </script>
    <script src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js" type="module"></script>
    <script src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js" nomodule></script>
</body>
</html>