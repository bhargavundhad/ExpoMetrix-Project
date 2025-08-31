<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - ExpoMetrix</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="logstyle.css">
    <link rel="shortcut icon" href="logowebsite.jpeg">

    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="css/tiny-slider.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="form-box login">
            <form action="auth.php" method="post">
                <h1>Login</h1>

                <?php
                if (isset($_SESSION['error'])) {
                    echo "<p style='color: red;'>" . $_SESSION['error'] . "</p>";
                    unset($_SESSION['error']);
                }
                ?>

                <div class="input-box">
                    <input type="text" name="username" placeholder="Username" required>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>
                <div class="input-box">
                    <select name="user_type" id="login_user_type" required>
                        <option value="organizer" <?php if (isset($user_type) && $user_type == 'organizer') echo 'selected'; ?>>Organizer</option>
                        <option value="vendor" <?php if (isset($user_type) && $user_type == 'vendor') echo 'selected'; ?>>Vendor</option>
                    </select>
                    <i class='bx bxs-user-check'></i>
                </div>

                <button type="submit" name="login" class="btn">Login</button>
                <a href="#" id="forget-password-link">Forget Password?</a>
            </form>
        </div>

        <div class="form-box register">
            <form action="auth.php" method="post">
                <h1>Registration</h1>
                <div class="input-box">
                    <input type="text" name="username" placeholder="Username" required>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="email" name="email" placeholder="Email" required>
                    <i class='bx bxs-envelope'></i>
                </div>
                <div class="input-box">
                    <input type="text" name="password" placeholder="Password" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>

                <div class="input-box">
                    <input type="text" name="fullname" placeholder="Full Name" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>

                <div class="input-box">
                    <input type="text" name="number" placeholder="Mobile Number" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>

                <div class="input-box">
                    <select name="user_type" required>
                        <option value="organizer">Organizer</option>
                        <option value="vendor">Vendor</option>
                    </select>
                    <i class='bx bxs-user-check'></i>
                </div>
                <button type="submit" name="register" class="btn">Register</button>
            </form>
        </div>

        <div class="toggle-box">
            <div class="toggle-panel toggle-left">
                <h1>Hello, Welcome!</h1>
                <p>Don't have an account?</p>
                <button class="btn register-btn">Register</button>
            </div>
            <div class="toggle-panel toggle-right">
                <h1>Welcome Back!</h1>
                <p>Already have an account?</p>
                <button class="btn login-btn">Login</button>
            </div>
        </div>
    </div>

    <!-- Start Footer Section -->
    <footer class="footer-section">
        <div class="container relative">

            <div class="sofa-img">
                <img src="image/sofa.jpeg" alt="Image" class="img-fluid">
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="subscription-form">
                        <h3 class="d-flex align-items-center"><span class="me-1"><img src="image/envelope-outline.svg"
                                    alt="Image" class="img-fluid"></span><span>Stay Updated</span></h3>

                        <div class="social-connect mb-4">
                            <p>Follow us on social media for the latest exhibition trends and ExpoMetrix updates</p>
                            <ul class="list-unstyled d-flex social-icons">
                                <li class="me-3"><a href="#" class="social-icon"><i
                                            class="fa-brands fa-facebook-f"></i></a></li>
                                <li class="me-3"><a href="#" class="social-icon"><i
                                            class="fa-brands fa-twitter"></i></a></li>
                                <li class="me-3"><a href="#" class="social-icon"><i
                                            class="fa-brands fa-instagram"></i></a></li>
                                <li class="me-3"><a href="#" class="social-icon"><i
                                            class="fa-brands fa-linkedin"></i></a></li>
                            </ul>
                        </div>

                        <div class="contact-options">
                            <p><i class="fa-solid fa-envelope me-2"></i> Email: <a
                                    href="#">harshvisaveliya04@gmail.com</a></p>
                            <p><i class="fa-solid fa-phone me-2"></i> Phone: +91 9023841284</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-5 mb-5">
                <div class="col-lg-4">
                    <div class="mb-4 footer-logo-wrap"><a href="#" class="footer-logo">ExpoMetrix<span></span></a></div>
                    <p class="mb-4">From Blueprint to Booked — Instantly.</p>
                    <p>Explore a smarter way to manage your expo, where technology and creativity converge to create a
                        streamlined, user-friendly experience. Join us in revolutionizing the way exhibitions are
                        planned and executed.</p>
                </div>

                <div class="col-lg-8">
                    <div class="row links-wrap">
                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <li><a href="about.html">About us</a></li>
                                <li><a href="services.html">Services</a></li>
                            </ul>
                        </div>

                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <li><a href="#">Support</a></li>
                                <li><a href="contact.html">Contact us</a></li>
                            </ul>
                        </div>

                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <li><a href="#">Privacy Policy</a></li>
                                <li><a href="#">Our team</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-top copyright">
                <div class="row pt-4">
                    <div class="col-lg-6">
                        <p class="mb-2 text-center text-lg-start">Copyright &copy;
                            <script>
                                document.write(new Date().getFullYear());
                            </script>. All Rights Reserved. &mdash;
                            Designed with love by <a href="index.html">ExpoMetrix</a> Distributed By <a
                                href="index.html">ExpoMetrix</a>
                        </p>
                    </div>

                    <div class="col-lg-6 text-center text-lg-end">
                        <ul class="list-unstyled d-inline-flex ms-auto">
                            <li class="me-4"><a href="#">Terms &amp; Conditions</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </footer>
    <!-- End Footer Section -->

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/tiny-slider.js"></script>
    <script src="js/custom.js"></script>
    <script src="script.js"></script>

    <!-- Add JavaScript for forget password functionality -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle forget password link click
            document.getElementById('forget-password-link').addEventListener('click', function(e) {
                e.preventDefault();

                // Get the selected user type
                const userTypeSelect = document.getElementById('login_user_type');
                const selectedUserType = userTypeSelect.value;

                if (selectedUserType) {
                    // Redirect to forget password page with the selected user type
                    window.location.href = 'forget_password.php?user_type=' + selectedUserType;
                } else {
                    alert('Please select a user type first');
                }
            });
        });
    </script>
</body>

</html>