<?php
session_start();
include("connection.php");

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $gender = $_POST['gender'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    
    // Simple validation
    if (!empty($name) && !empty($email) && !empty($password) && !empty($cpassword)) {
        if ($password === $cpassword) {
            // Check if email already exists
            $check_sql = "SELECT email FROM customer_register WHERE email='$email'";
            $result_check = mysqli_query($conn, $check_sql);
            
            if (mysqli_num_rows($result_check) == 0) {
                // Insert new user with all required fields
                $user_sql = "INSERT INTO customer_register (name, address, email, contact, gender, password, cpassword) 
                             VALUES ('$name', '$address', '$email', '$contact', '$gender', '$password', '$cpassword')";
                
                if (mysqli_query($conn, $user_sql)) {
                    echo '<script>alert("Registration successful! Please login.")</script>';
                    echo '<script>location.replace("./CustomerLogin.php");</script>';
                } else {
                    echo '<script>alert("Registration failed")</script>';
                }
            } else {
                echo '<script>alert("Email already exists")</script>';
            }
        } else {
            echo '<script>alert("Passwords do not match")</script>';
        }
    } else {
        echo '<script>alert("Please fill all required fields")</script>';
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
    <link rel="stylesheet" href="./CustomerRegister.css">
</head>

<body>
    <section>
        <div class="form-box">
            <div class="form-value">
                <form method="POST" action="">
                    <h2>Customer Register</h2>

                    <div class="inputbox">
                        <input type="text" id="name" name="name" required autocomplete="off">
                        <label for="name">Name</label>
                    </div>

                    <div class="inputbox">
                        <input type="text" id="address" name="address" required autocomplete="off">
                        <label for="address">Address</label>
                    </div>

                    <div class="inputbox">
                        <input type="text" id="email" name="email" required autocomplete="off">
                        <label for="email">E-mail</label>
                    </div>

                    <div class="inputbox">
                        <input type="text" id="contact" name="contact" required autocomplete="off">
                        <label for="contact">Contact</label>
                    </div>

                    <div class="inputbox">
                        <label for="gender" class="gender">Gender:</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="inputbox">
                        <ion-icon name="eye" id="togglePassword"></ion-icon>
                        <input type="password" id="password" name="password" required autocomplete="off">
                        <label for="password">Password</label>
                    </div>

                    <div class="inputbox">
                        <ion-icon name="eye" id="toggleCPassword"></ion-icon>
                        <input type="password" id="cpassword" name="cpassword" required autocomplete="off">
                        <label for="cpassword">Confirm Password</label>
                    </div>

                    <button type="submit" name="submit">Register</button>
                    
                    <div class="register">
                        <p>Already Registered <a href="./CustomerLogin.php">Login now</a></p>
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
        const cpasswordInput = document.getElementById("cpassword");
        const toggleCPasswordIcon = document.getElementById("toggleCPassword");

        togglePasswordIcon.style.display = "none";
        toggleCPasswordIcon.style.display = "none";

        passwordInput.addEventListener("input", function () {
            if (passwordInput.value.length > 0) {
                togglePasswordIcon.style.display = "inline";
            } else {
                togglePasswordIcon.style.display = "none";
            }
        });

        cpasswordInput.addEventListener("input", function () {
            if (cpasswordInput.value.length > 0) {
                toggleCPasswordIcon.style.display = "inline";
            } else {
                toggleCPasswordIcon.style.display = "none";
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

        toggleCPasswordIcon.addEventListener("click", function () {
            togglePasswordVisibility(cpasswordInput, toggleCPasswordIcon);
        });
    </script>
    <script src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js" type="module"></script>
    <script src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js" nomodule></script>
</body>
</html>