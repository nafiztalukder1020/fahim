<?php
// footer.php
?>
  </main>

  <!-- FOOTER -->
  <footer class="site-footer" role="contentinfo">
    <div class="footer-inner">
      <div>
        <div class="footer-brand">
          <img alt="logo" src="DG logo.png">
          <div class="brand-copy">
            <h3>Dawaghor</h3>
            <p>Bangladesh's most trusted online pharmacy and healthcare platform.</p>
          </div>
        </div>
        <div style="height:18px"></div>
        <div style="color:var(--muted); font-size:13px;">
          <strong>Download Our App</strong>
          <div style="margin-top:10px;">
            <a class="app-btn" href="#">
              <span style="font-size:16px;">▶</span>
              <span>Under working</span>
            </a>
          </div>
        </div>
      </div>

      <div class="footer-col">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="#">About us</a></li>
          <li><a href="#">Terms & conditions</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Return and Refund Policy</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Support</h4>
        <ul>
          <li><a href="#">Contact us</a></li>
          <li><a href="#">Career</a></li>
          <li><a href="#">FAQ</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Address</h4>
        <div class="address-line">
          Cumilla Medical College Road, 
          Kuchaituli,moddom para,
          Cumilla,Bangladesh
        </div>

        <h4 style="margin-top:14px;">Contact</h4>
        <div class="address-line">support@medeasy.health<br>+880 </div>
      </div>
    </div>

    <div class="footer-lower" style="max-width:1200px;margin:0 auto;padding:0 6vw;">
      <div style="display:flex;align-items:center;gap:16px;">
        <div style="display:flex;flex-direction:column;">
          <strong style="color:#e8f8ff">Download Our App</strong>
          <small style="color:var(--muted)">Get the app for faster checkout & offers</small>
        </div>
      </div>

      <div class="socials">
        <div style="text-align:right;margin-right:8px;color:var(--muted);font-size:13px;">Connect With Us</div>
        <a class="icon" href="#" aria-label="facebook"><div class="icon">f</div></a>
        <a class="icon" href="#" aria-label="youtube"><div class="icon">▶</div></a>
        <a class="icon" href="#" aria-label="linkedin"><div class="icon">in</div></a>
      </div>
    </div>

    <div class="payment-strip" aria-hidden="false">
      <div class="we-accept">We Accept</div>
      <img src="bkash.png" alt="payment1">
      <img src="nagad.png" alt="payment2">
      <img src="roket.png" alt="payment3">
      <img src="upay.png" alt="payment4">
      <img src="visa.png" alt="payment5">
    </div>

    <div class="footer-bottom">
      <div>© <?=date('Y')?> Dawaghor. All rights reserved. | Designed with ❤️ in Bangladesh</div>
      <div style="color:var(--muted)">Made by Nafiz </div>
    </div>
  </footer>

  <!-- Floating Back-to-Top & Chat and login modal (same IDs used in original) -->
  <div class="floating" aria-hidden="false">
    <button class="btn-circle" id="toTop" title="Back to top">
      <i class="fa-solid fa-arrow-up"></i>
    </button>

    <button class="chat" id="openChat" title="Chat with us">
      <i class="fa-solid fa-comment-dots"></i>
      <span class="chat-dot"></span>
    </button>
  </div>

  <script src="script.js"></script>
  <!-- Login overlay & modal same markup -->
  <div class="login-overlay" id="loginOverlay" style="display:none"></div>

  <div class="login-modal" id="loginModal">
    <div class="login-content">
      <button class="close-login" id="closeLogin">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="login-left">
        <img src="login-illustration.png" alt="">
        <h3>Instant support & reply</h3>
        <p>We will reply once you ask for help.</p>
      </div>

      <div class="login-right">
        <h2>Login</h2>

        <label>Phone Number</label>
        <div class="phone-box">
          <span>(+88) BD</span>
          <input type="text" id="phoneInput" placeholder="Enter number">
        </div>

        <button class="send-btn" id="sendPhoneBtn">Send</button>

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

  <script>
    // login modal triggers
    document.getElementById('loginTrigger')?.addEventListener('click', function(e){
      document.getElementById('loginOverlay').style.display = 'block';
      document.getElementById('loginModal').classList.add('active');
    });
    document.getElementById('closeLogin')?.addEventListener('click', function(){
      document.getElementById('loginOverlay').style.display = 'none';
      document.getElementById('loginModal').classList.remove('active');
    });
    document.getElementById('loginOverlay')?.addEventListener('click', function(){
      document.getElementById('loginOverlay').style.display = 'none';
      document.getElementById('loginModal').classList.remove('active');
    });

    // send phone -> AJAX to login.php
    document.getElementById('sendPhoneBtn')?.addEventListener('click', function(){
      const phone = document.getElementById('phoneInput').value.trim();
      if(!phone) { alert('Enter phone'); return; }
      fetch('login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ phone })
      })
      .then(r=>r.json())
      .then(data=>{
        if(data.success){
          location.reload();
        } else {
          alert(data.error || 'Login failed');
        }
      })
      .catch(()=>alert('Network error'));
    });
  </script>

</body>
</html>
