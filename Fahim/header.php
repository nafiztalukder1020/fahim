<?php
// header.php
require_once 'session.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dawaghor</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <div class="left-sec">
        <a href="index.php" class="logo">
          <img src="DG logo.png" alt="Dawaghor">
        </a>
        <div class="delivery">
          <i class="fa-solid fa-location-dot"></i>
          <span>Delivery to</span>
          <strong>Cumilla</strong>
          <i class="fa-solid fa-chevron-down dropdown"></i>
        </div>
      </div>

      <div class="search-area">
        <select class="category">
          <option>All</option>
          <option>Exclusive Deals</option>
          <option>Medicine</option>
          <option>Devices</option>
        </select>

        <input type="text" placeholder='Search for "Medicine"'>
        <button class="search-btn"><i class="fa-solid fa-search"></i></button>
      </div>

      <div class="topbar-icons">
        <!-- User Area -->
        <a href="#" class="user-area">
          <i class="fa-regular fa-user"></i>
          <div class="user-text">
            <?php if (is_logged_in()): 
                $u = current_user();
            ?>
              Hello, <?=htmlspecialchars($u['name'])?> <br>
              <span><a href="logout.php" style="color:inherit;text-decoration:none">Logout</a></span>
            <?php else: ?>
              Hello, User <br>
              <span id="loginTrigger" style="cursor:pointer">Account & Orders</span>
            <?php endif; ?>
          </div>
        </a>

        <!-- Cart with dynamic count -->
        <?php
        $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
        ?>
        <a href="cart.php" class="cart" id="cartBtn">
          <i class="fa-solid fa-cart-shopping"></i>
          <span class="cart-count"><?= $cart_count ?></span>
        </a>

      </div>
    </div>
  </header>

  <main class="container layout">

  <!-- LOGIN POPUP OVERLAY -->
  <div class="login-overlay" id="loginOverlay" style="display:none"></div>

  <!-- LOGIN MODAL -->
  <div class="login-modal" id="loginModal" style="display:none">
    <div class="login-content">

      <!-- Close Button -->
      <button class="close-login" id="closeLogin">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="login-left">
        <img src="login-illustration.png">
        <h3>Instant support & reply</h3>
        <p>We will reply once you ask for help.</p>
      </div>

      <div class="login-right">
        <h2>Login</h2>

        <label>Phone Number</label>
        <div class="phone-box">
          <span>(+88) BD</span>
          <input type="number" placeholder="Enter number">
        </div>

        <button class="send-btn">Send</button>

        <div class="or">or</div>

        <div class="social-login">
          <button><i class="fa-brands fa-google"></i></button>
          <button><i class="fa-brands fa-facebook"></i></button>
          <button><i class="fa-brands fa-linkedin"></i></button>
        </div>

        <p class="terms">
          By continuing you agree to
          <a href="#">Terms</a>,
          <a href="#">Privacy</a>,
          <a href="#">Refund Policy</a>
        </p>
      </div>

    </div>
  </div>

  <!-- LOGIN & CART SCRIPT -->
  <script>
  // CART Drawer is already here if needed
  const cartDrawer = document.getElementById('cartDrawer');
  const closeCart = document.getElementById('closeCart');
  const cartButtons = [
      document.getElementById('cartBtn'),
      document.getElementById('openCart')
  ];
  cartButtons.forEach(btn => {
      if(btn){
        btn.addEventListener('click', () => {
          if(cartDrawer) cartDrawer.classList.add('open');
        });
      }
  });
  if(closeCart){
    closeCart.addEventListener('click', () => {
        cartDrawer.classList.remove('open');
    });
  }
  window.addEventListener('click', (e) => {
      if (e.target === cartDrawer) cartDrawer.classList.remove('open');
  });

  // LOGIN Modal
  const loginTrigger = document.getElementById('loginTrigger');
  const loginOverlay = document.getElementById('loginOverlay');
  const loginModal = document.getElementById('loginModal');
  const closeLogin = document.getElementById('closeLogin');

  if(loginTrigger){
      loginTrigger.addEventListener('click', () => {
          loginOverlay.style.display = 'block';
          loginModal.style.display = 'block';
      });
  }

  if(closeLogin){
      closeLogin.addEventListener('click', () => {
          loginOverlay.style.display = 'none';
          loginModal.style.display = 'none';
      });
  }

  if(loginOverlay){
      loginOverlay.addEventListener('click', () => {
          loginOverlay.style.display = 'none';
          loginModal.style.display = 'none';
      });
  }
  </script>
