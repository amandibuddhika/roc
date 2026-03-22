<?php echo apply_filters( 'egovt_render_footer', '' ); ?>

</div>	
<?php wp_footer(); ?>
</body>
</html>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- ================= FOOTER START ================= -->
<footer class="roc-footer">

  <div class="footer-container">

    <!-- Column 1 (Logo + Description + Social) -->
    <div class="footer-column footer-about">
      <img src="http://localhost/roc/wp-content/uploads/2026/02/ChatGPT-Image-Feb-19-2026-11_02_06-AM-1.png" alt="ROC Logo" class="footer-logo">
      
      <p>
        The Department of the Registrar of Companies – Sri Lanka is responsible 
        for the registration, regulation and supervision of companies under 
        the Companies Act No. 07 of 2007.
      </p>

      <!-- Social Icons under description -->
      <div class="social-icons">
        <a href="https://www.facebook.com/drc.gov/"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
        <a href="#"><i class="fab fa-x-twitter"></i></a>
        
      </div>
    </div>

    <!-- Column 2 -->
    <div class="footer-column">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="http://localhost/roc/">Home</a></li>
        <li><a href="http://localhost/roc/?page_id=6516">About Us</a></li>
        <li><a href="http://localhost/roc/?page_id=6518">Functions</a></li>
        <li><a href="http://localhost/roc/?page_id=6522">Divisions</a></li>
        <li><a href="http://localhost/roc/?page_id=6528">E-Services</a></li>
        <li><a href="http://localhost/roc/?page_id=6534">Downloads</a></li>
        <li><a href="http://localhost/roc/?page_id=6540">News & Notices</a></li>
        <li><a href="http://localhost/roc/?page_id=6532">FAQ</a></li>
      </ul>
    </div>

    <!-- Column 3 -->
    <div class="footer-column">
      <h4>Important Links</h4>
      <ul>
        <li><a href="http://localhost/roc/?page_id=6534">Companies Act No. 07 of 2007</a></li>
        <li><a href="http://localhost/roc/?page_id=7656">RTI Information</a></li>
        <li><a href="http://localhost/roc/?page_id=6546">Statistics</a></li>
        <li><a href="http://localhost/roc/?page_id=6534">Public Complaints</a></li>
        <li><a href="http://localhost/roc/?page_id=6534">Annual Reports</a></li>
        <li><a href="http://localhost/roc/?page_id=6534">Procurement</a></li>
        <li><a href="http://localhost/roc/?page_id=6536">Sitemap</a></li>
        <li><a href="http://localhost/roc/?page_id=6536">Disclaimer</a></li>
      </ul>
    </div>

    <!-- Column 4 (Contact + Square Map) -->
    <div class="footer-column footer-contact">
      <h4>Contact Information</h4>

      <p>
        No. 400, D. R. Wijewardena Mawatha,<br>
        Colombo 10, Sri Lanka<br><br>
        Tel: +94 11 2691007<br>
        Email: info@roc.gov.lk
      </p>

      <!-- Square Map -->
      <div class="footer-map">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.765862530786!2d79.86142031431288!3d6.927078194993911!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae259b7d7b8e1ff%3A0xb905a1e30e6c75d0!2sDepartment%20of%20Registrar%20of%20Companies!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk"
          width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    © 2026 Department of the Registrar of Companies – Sri Lanka. All Rights Reserved.
  </div>

</footer>

<style>

/* ================= FOOTER STYLE ================= */

.roc-footer {
  background:#0a1f44;
  color: #ffffff;
  padding: 60px 20px 30px;
}

.footer-container {
  max-width: 1300px; /* wider so everything fits one row */
  margin: auto;
  display: flex;
  gap: 30px;
  justify-content: space-between;
  align-items: flex-start;
}

.footer-column {
  flex: 1;
  min-width: 200px;
}

.footer-about {
  flex: 1.4; /* slightly wider so text fits nicely */
}

.footer-logo {
  width: 220px;
  margin-bottom: 15px;
}

.footer-column h4 {
  margin-bottom: 15px;
  font-size: 1.05rem;
  font-weight: 600;
  border-bottom: 2px solid rgba(255,255,255,0.2);
  padding-bottom: 6px;
}

.footer-column p {
  font-size: 0.9rem;
  line-height: 1.6;
  opacity: 0.9;
}

.footer-column ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-column ul li {
  margin-bottom: 7px;
}

.footer-column ul li a {
  text-decoration: none;
  color: #ffffff;
  font-size: 0.85rem;
  opacity: 0.85;
  transition: 0.3s;
}

.footer-column ul li a:hover {
  opacity: 1;
  padding-left: 5px;
}

/* Square Map */
.footer-map {
  margin-top: 15px;
  width: 220px;
  height: 220px;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 3px 10px rgba(0,0,0,0.3);
}

/* Social Icons */
.social-icons {
  margin-top: 15px;
}

.social-icons a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  margin-right: 8px;
  border-radius: 50%;
  background: rgba(255,255,255,0.1);
  color: #ffffff;
  font-size: 15px;
  transition: 0.3s;
}

.social-icons a:hover {
  background: #0d3b91;
  transform: translateY(-3px);
}

/* Bottom */
.footer-bottom {
  text-align: center;
  margin-top: 40px;
  padding-top: 20px;
  border-top: 1px solid rgba(255,255,255,0.2);
  font-size: 0.85rem;
  opacity: 0.8;
}

/* Responsive */
@media (max-width: 992px) {
  .footer-container {
    flex-wrap: wrap;
  }

  .footer-map {
    width: 100%;
    height: 250px;
  }
}

@media (max-width: 768px) {
  .footer-container {
    flex-direction: column;
  }
}

</style>