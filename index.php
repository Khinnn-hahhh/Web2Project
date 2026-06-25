<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Racketin by Khinn</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="image/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

</head>
<body>
    <section>
        <nav>
            <div class="logo">
                <h1>Racket<span>IN</span></h1>
            </div>

            <ul>
                <?php if (isset($_SESSION['email'])): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
                <li><a href="#Products">Products</a></li>
                <li><a href="#Services">Services</a></li>
                <li><a href="#Contact">Contact</a></li>
            </ul>

            <div class="icons">
                <i class="fa-solid fa-heart"></i>
                <i class="fa-solid fa-cart-shopping"></i>
                <i class="fa-solid fa-circle-user"></i>
            </div>
        </nav>

        <div class="main" id="Home">
            <div class="main_content">

                </div>
                <div class="button">
                    <a href="#Products">SHOP NOW</a>
                    <i class="fa-solid fa-cart-shopping" style="color: rgb(30, 56, 103);"></i>
                </div>
            </div>
        </div>
    </section>

    <div class="product" id="Products">
        <h1>Products</h1>

        <div class="box">
            <div class="card">
                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/nanoflare_1000_z.png">
                </div>
    
                <div class="product_text">
                    <h2>Nanoflare 1000z</h2>
                    <p>
                        Extra stiff, Head-light, 4U(80g-84g) <br>Best for advanced player
                    </p>
                    <h3>180.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/100Zz.png">
                </div>
    
                <div class="product_text">
                    <h2>Astrox 100Zz</h2>
                    <p>
                        Extra stiff, Head-heavy, 3U & 4U <br> Best for advanced player
                    </p>
                    <h3>180.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/99pro2.webp">
                </div>
    
                <div class="product_text">
                    <h2>Astrox 99 Pro</h2>
                    <p>
                        Stiff, head-heavy, 3U & 4U, <br>Best for Advanced player
                    </p>
                    <h3>149.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/100Zz.png">
                </div>
    
                <div class="product_text">
                    <h2>Astrox 77 Pro</h2>
                    <p>
                        Midium, Head-heavy, 3U & 4U <br> Best for Intermediate player
                    </p>
                    <h3>160.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/NF700.webp">
                </div>
    
                <div class="product_text">
                    <h2>Nanoflare 700</h2>
                    <p>
                        Medium, Head-light, 4U <br> Best for Intermediate player
                    </p>
                    <h3>140.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/arc11-pro.webp">
                </div>
    
                <div class="product_text">
                    <h2>Arcsaber 11 Pro</h2>
                    <p>
                        Stiff, Even balance, 3U & 4U <br> Best for intermediate player
                    </p>
                    <h3>180.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/3ax88d-p_076-1_02.webp">
                </div>
    
                <div class="product_text">
                    <h2>Astrox 88D</h2>
                    <p>
                        Stiff, Head-heavy, 3U & 4U <br> Best for advanced player
                    </p>
                    <h3>190.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/arc7.webp">
                </div>
    
                <div class="product_text">
                    <h2>Arcsaber 7 Pro</h2>
                    <p>
                        Medium, Even balance, 4U <br> Best for intermediate player
                    </p>
                    <h3>160.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/NF-800P.webp">
                </div>
    
                <div class="product_text">
                    <h2>Nanoflare 800 Tour</h2>
                    <p>
                        Stiff, Fast maneuverability, 3U & 4U <br> Best for intermidiate player
                    </p>
                    <h3>200.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/NF-800P.webp">
                </div>
    
                <div class="product_text">
                    <h2>Nanoflare 800 Pro</h2>
                    <p>
                        Stiff, slighty head-light, 3U & 4U <br> Best for advanced player
                    </p>
                    <h3>180.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/arc7.webp">
                </div>
    
                <div class="product_text">
                    <h2>Arcsaber 7 Tour</h2>
                    <p>
                        Medium, Even balance, 4U <br> Best for intermediate Player
                    </p>
                    <h3>130.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/arc11-pro.webp">
                </div>
    
                <div class="product_text">
                    <h2>Arcsaber 11 Tour</h2>
                    <p>
                        Stiff, Even balance, 3U & 4U <br> Best for intermediate player
                    </p>
                    <h3>160.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/arc11-pro.webp">
                </div>
    
                <div class="product_text">
                    <h2>Nanoflare 1000 Tour</h2>
                    <p>
                        Extra stiff, Head-light, 3U & 4U <br> Best for Advanced player
                    </p>
                    <h3>150.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/3ax88d-p_076-1_02.webp">
                </div>
    
                <div class="product_text">
                    <h2>Astrox 99 Game</h2>
                    <p>
                        Medium, Head-heavy, 3U & 4U <br> Best for advanced player
                    </p>
                    <h3>145.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/3ax88d-p_076-1_02.webp">
                </div>
    
                <div class="product_text">
                    <h2>88D Tour</h2>
                    <p>
                        Stiff, Head-heavy, 3U & 4U <br> best for intermediate player
                    </p>
                    <h3>150.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>

            <div class="card">
                <div class="small_card">
                     <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-share"></i>
                </div>
    
                <div class="image">
                    <img src="image/NF700.webp">
                </div>
    
                <div class="product_text">
                    <h2>Nanoflare 700 Play</h2>
                    <p>
                        Hight-FLex, Head-light, 4U <br> Best for Beginner 
                    </p>
                    <h3>75.00$</h3>
                    <a href="#" class="btn">Add To Cart</a>
                </div>
            </div>
        </div>
    </div>


    <div class="services" id="Services">
        <h1>our<span>services</span></h1>

        <div class="services_cards">
            <div class="services_box">
                <i class="fa-solid fa-truck-fast"></i>
                <h3>Fast Delivery</h3>
                <p>
                    We provider fast delivery.
                </p>
            </div>

            <div class="services_box">
                <i class="fa-solid fa-rotate-left"></i>
                <h3>1Week Replacement</h3>
                <p>
                    We provide easy replacement.
                </p>
            </div>

            <div class="services_box">
                <i class="fa-solid fa-headset"></i>
                <h3>24 x 7 Support</h3>
                <p>
                    We reliable customer support.
                </p>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer_main" id="Contact">
            <div class="tag">
                <h1>Contact</h1>
                <a href="#"><i class="fa-solid fa-house"></i>Sihanouk/Cambodia</a>
                <a href="#"><i class="fa-solid fa-phone"></i>+855 849 920 0</a>
                <a href="#"><i class="fa-solid fa-envelope"></i>naikhyn@gmail.com</a>
            </div>

            <div class="tag">
                <h1>Get help</h1>
                <a href="#" class="center">FAQ</a>
                <a href="#" class="center">Delivery</a>
                <a href="#" class="center">Returns</a>
                <a href="#" class="center">Payment options</a>
            </div>

            <div class="tag">
                <h1>Our store</h1>
                <a href="#" class="center">Cambodia</a>
            </div>

            <div class="tag">
                <h1>Follow Us</h1>
                <div class="social_link">
                    <a href="https://www.facebook.com/share/1GjiSeQ9rY/?mibextid=wwXIfr"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="https://www.instagram.com/yonex_badminton?igsh=MTh1aXdoM2l2eXphbg=="><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="tag">
                <h1>Newsletter</h1>
                <div class="search_bar">
                    <input type="text" placeholder="Your email ed here">
                    <button type="submit">Subscribe</button>
                </div>
            </div>

        </div>
    </footer>

</body>
</html>