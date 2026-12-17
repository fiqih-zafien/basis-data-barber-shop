<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Ibiza Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="main-container">
        
        <section id="contact-hero" class="contact-section-bg">
            <nav>
                <div class="menu-icon"><i class="fas fa-bars text-gold"></i></div>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    
                    <a href="contact.php" class="active">Contact Us</a>
                    <a href="review.php">Review</a>
                </div>
                <div class="auth-buttons">
                    <a href="#" class="btn" onclick="showSignIn()">Sign In</a>
                    <a href="#" class="btn" onclick="showLogin()">Login</a>
                </div>
            </nav>

            <div class="contact-wrapper">
                <h2 class="page-title serif-font">CONTACT US</h2>
                
                <div class="contact-split-container">
                    <div class="blue-dashed-box contact-box-left">
                        <h2 class="serif-font">Come Visit Us</h2>
                        
                        <div class="info-group">
                            <h5>Office</h5>
                            <p>Ibiza Barbershop (berlokasi di Karah),<br>Jl. Kb. Agung No.15, Karah, Kec. Jambangan,<br>Surabaya, Jawa Timur 60232.</p>
                        </div>

                        <div class="info-group">
                            <h5>Contact</h5>
                            <p>ibizabarbershop@gmail.com<br>@ibiza_barberpassion</p>
                        </div>

                        <div class="info-group">
                            <h5>Working Hours</h5>
                            <p>Monday - Sunday<br>10 AM - 10 PM</p>
                        </div>
                    </div>

                    <div class="blue-dashed-box contact-box-right">
                        <form action="#">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Your name</label>
                                    <input type="text" placeholder="">
                                </div>
                                <div class="form-group">
                                    <label>Your email</label>
                                    <input type="email" placeholder="">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Subject</label>
                                <input type="text" placeholder="">
                            </div>
                            <div class="form-group">
                                <label>Your message</label>
                                <textarea rows="4" placeholder=""></textarea>
                            </div>
                            <button type="submit" class="btn-gold-block">BOOK APPOINTMENT</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <section id="gallery">
            <div class="gallery-split">
                <div class="slogan-side">
                    <div>
                        <h2>"Fresh Cut,<br>Fresh Confidence"</h2>
                        <p style="margin-top: 20px; color: #aaa;">Sekali potong langsung percaya diri</p>
                    </div>
                </div>
                <div class="image-grid-side">
                    <div class="grid-img" style="background-image: url('https://images.unsplash.com/photo-1621605815971-fbc98d665033?q=80&w=2070&auto=format&fit=crop');"></div>
                    <div class="grid-img" style="background-image: url('https://images.unsplash.com/photo-1503951914875-452162b0f3f1?q=80&w=2070&auto=format&fit=crop');"></div>
                    <div class="grid-img" style="background-image: url('https://images.unsplash.com/photo-1599351431202-6e0c051dd6a3?q=80&w=2072&auto=format&fit=crop');"></div>
                    <div class="grid-img" style="background-image: url('https://images.unsplash.com/photo-1532710093739-9470acff878f?q=80&w=2070&auto=format&fit=crop');"></div>
                </div>
            </div>
        </section>

        <section id="contact-footer">
            <h2 class="serif-font" style="margin-bottom: 30px; font-size: 2.5rem;">CONTACT US</h2>
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <h5>ADDRESS</h5>
                    <p>Ibiza Barbershop<br>Surabaya, Jawa Timur.</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <h5>EMAIL</h5>
                    <p>ibizabarbershop@gmail.com</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <h5>PHONE</h5>
                    <p>0896-6800-8800</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <h5>WORKING HOURS</h5>
                    <p>Monday - Sunday<br>10 AM - 10 PM</p>
                </div>
            </div>
            <footer>
                &copy; Copyright Ibiza Barbershop 2024
            </footer>
        </section>

    </div>

    <div class="overlay" id="overlay-signin">
        <div class="overlay-content">
            <div class="overlay-logo">
                 <div class="hero-logo" style="padding: 0; margin-right: 50px;">
                    <div class="logo-decoration text-gold"><i class="fas fa-crown"></i></div>
                    <h1 class="serif-font" style="font-size: 2.5rem;">IBIZA</h1>
                    <div class="icon-center text-gold" style="font-size: 2rem; margin: 5px 0;"><i class="fas fa-cut"></i></div>
                    <span class="serif-font" style="font-size: 1rem;">BARBERSHOP</span>
                </div>
            </div>
            <div class="overlay-form-container">
                <h2>Sign In</h2>
                <form>
                    <div class="input-group">
                        <label for="signin-name">Name</label>
                        <input type="text" id="signin-name" name="name">
                    </div>
                    <div class="input-group">
                        <label for="signin-username">Username</label>
                        <input type="text" id="signin-username" name="username">
                    </div>
                    <div class="input-group">
                        <label for="signin-password">Password</label>
                        <input type="password" id="signin-password" name="password">
                    </div>
                    <button type="submit" class="overlay-btn">Sign In</button>
                </form>
                <p class="overlay-footer">Already have an account? <a href="#" onclick="showLogin()">Login</a></p>
            </div>
        </div>
    </div>

    <div class="overlay" id="overlay-login">
        <div class="overlay-content">
            <div class="overlay-logo">
                <div class="hero-logo" style="padding: 0; margin-right: 50px;">
                    <div class="logo-decoration text-gold"><i class="fas fa-crown"></i></div>
                    <h1 class="serif-font" style="font-size: 2.5rem;">IBIZA</h1>
                    <div class="icon-center text-gold" style="font-size: 2rem; margin: 5px 0;"><i class="fas fa-cut"></i></div>
                    <span class="serif-font" style="font-size: 1rem;">BARBERSHOP</span>
                </div>
            </div>
            <div class="overlay-form-container">
                <h2>Login</h2>
                <p class="login-subtitle">Log in to your account</p>
                <form>
                    <div class="input-group">
                        <label for="login-username">Username</label>
                        <input type="text" id="login-username" name="username">
                    </div>
                    <div class="input-group">
                        <label for="login-password">Password</label>
                        <input type="password" id="login-password" name="password">
                    </div>
                    <button type="submit" class="overlay-btn">Log In</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showSignIn() {
            document.getElementById('overlay-signin').style.display = 'flex';
            document.getElementById('overlay-login').style.display = 'none';
        }

        function showLogin() {
            document.getElementById('overlay-login').style.display = 'flex';
            document.getElementById('overlay-signin').style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('overlay')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>