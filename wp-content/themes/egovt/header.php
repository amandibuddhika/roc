<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
}

body{
  font-family:"Segoe UI", Arial, sans-serif;
}

/* ================= TOP HEADER ================= */

.top-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:12px 40px;
  background:#fff;
  border-bottom:1px solid #e5e5e5;
}

.logo-title{
  display:flex;
  align-items:center;
  gap:10px;
}

.logo-title img{
  height:70px;
}

.title-text{
  display:flex;
  flex-direction:column;
}

.main-title{
  font-size:20px;
  font-weight:700;
  color:#003366;
}

.subtitle{
  font-size:14px;
  color:#666;
}

.header-right{
  display:flex;
  align-items:center;
  gap:15px;
}

/* ================= GOOGLE TRANSLATE ================= */

#google_translate_element select{
  padding:5px 12px;
  border-radius:20px;
  border:1px solid #ccc;
  background:#fff;
  color:#003366;
  font-weight:500;
  cursor:pointer;
}

.goog-logo-link,
.goog-te-gadget span,
.goog-te-gadget img,
iframe.goog-te-banner-frame,
.goog-te-banner-frame.skiptranslate {
    display:none !important;
}
body { top:0 !important; }

/* ================= SEARCH BAR ================= */

.search-bar{
  position:relative;
}

.search-bar input{
  padding:6px 15px;
  border-radius:20px;
  border:1px solid #ccc;
  width:200px;
}

.search-bar button{
  position:absolute;
  right:0;
  top:0;
  bottom:0;
  border:none;
  background:#003366;
  color:#fff;
  padding:0 12px;
  border-radius:0 20px 20px 0;
  cursor:pointer;
}

/* LIVE SEARCH RESULTS */

#search-results{
  position:absolute;
  top:42px;
  left:0;
  width:100%;
  background:#fff;
  border:1px solid #ddd;
  border-radius:8px;
  max-height:300px;
  overflow-y:auto;
  display:none;
  z-index:9999;
}

#search-results a{
  display:block;
  padding:10px 15px;
  text-decoration:none;
  color:#003366;
  font-size:14px;
  border-bottom:1px solid #eee;
}

#search-results a:last-child{
  border-bottom:none;
}

#search-results a:hover{
  background:#f2f2f2;
}

/* ================= VISIT EROC BUTTON ================= */

.visit-eroc{
  display:flex;
  align-items:center;
  gap:8px;
  background:#e5e5e5;
  color:#003366;
  padding:7px 18px;
  border-radius:20px;
  font-weight:600;
  text-decoration:none;
  transition:0.3s ease;
}

.visit-eroc:hover{
  background:#ffb300 !important;
  color:#003366 !important;
}

.visit-eroc:active{
  background:#ff9800 !important;
  transform:scale(0.97);
}

.visit-eroc .visit-icon{
  height:30px;
  border-radius:50%;
  border:1px solid #ccc;
}

/* ================= NAVIGATION ================= */

.nav-bar{
  display:flex;
  align-items:center;
  justify-content:center;
  position:relative;
  background: linear-gradient(120deg,#0b4f6c,#005792,#0077b6);
  padding:8px 40px;
}

.nav-menu,
.nav-menu ul{
  list-style:none;
  margin:0;
  padding:0;
}

.nav-menu{
  display:flex;
  gap:75px;
}

.nav-menu li{
  position:relative;
}

.nav-menu li a{
  color:#fff;
  text-decoration:none;
  font-weight:500;
  display:block;
  padding:8px 0;
  font-size:16px;
  transition:0.3s;
}

.nav-menu li:hover > a{
  color:#ffb300;
}

/* Dropdown */

.nav-menu .sub-menu{
  display:none;
  position:absolute;
  top:100%;
  left:0;
  background:#003366;
  min-width:220px;
  padding:10px 0;
  border-radius:4px;
  z-index:9999;
}

.nav-menu .sub-menu li a{
  padding:10px 18px;
  font-weight:400;
  font-size:15px;
  color:#fff;
}

.nav-menu .sub-menu li a:hover{
  background:#ffb300;
  color:#0059b3;
}

.nav-menu li:hover > .sub-menu{
  display:block;
}

/* ================= SOCIAL ================= */

.social-buttons{
  position:absolute;
  right:40px;
  display:flex;
  gap:10px;
}

.social-buttons a{
  width:30px;
  height:30px;
  background:#fff;
  color:#003366;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  text-decoration:none;
}

/* ================= MOBILE ================= */

.hamburger{
  position:absolute;
  left:40px;
  display:none;
  font-size:22px;
  color:#fff;
  cursor:pointer;
}

@media(max-width:992px){

  .nav-menu{
    flex-direction:column;
    display:none;
    width:100%;
    margin-top:15px;
    background:#003366;
    padding:10px;
    gap:0;
  }

  .nav-bar.active .nav-menu{
    display:flex;
  }

  .nav-menu li a{
    padding:10px;
  }

  .hamburger{
    display:block;
  }

  .social-buttons{
    position:static;
    margin-top:10px;
  }

  .header-right{
    flex-direction:column;
    align-items:flex-start;
    gap:10px;
  }
}
</style>
</head>

<body <?php body_class(); ?>>

<div class="top-header">
  <div class="logo-title">
    <img src="http://localhost/roc/wp-content/uploads/2026/02/ChatGPT-Image-Feb-18-2026-09_59_35-AM.png">
    <div class="title-text">
      <span class="main-title">Department of the Registrar of Companies</span>
      <span class="subtitle">Sri Lanka</span>
    </div>
  </div>

  <div class="header-right">

    <div id="google_translate_element"></div>

    <div class="search-bar">
      <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
        <input type="text" id="live-search" name="s" placeholder="Search..." autocomplete="off">
        <button type="submit"><i class="fa fa-search"></i></button>
      </form>
      <div id="search-results"></div>
    </div>

    <a href="https://eroc.drc.gov.lk/" class="visit-eroc">
      Visit eROC
      <img src="http://localhost/roc/wp-content/uploads/2026/02/favicon.png" class="visit-icon"/>
    </a>

  </div>
</div>

<nav class="nav-bar">
  <div class="hamburger"><i class="fa fa-bars"></i></div>

  <?php
  wp_nav_menu(array(
    'theme_location' => 'primary',
    'menu_class'     => 'nav-menu',
    'container'      => false,
  ));
  ?>

  <div class="social-buttons">
    <a href="#"><i class="fab fa-facebook-f"></i></a>
    <a href="#"><i class="fab fa-twitter"></i></a>
    <a href="#"><i class="fab fa-linkedin-in"></i></a>
  </div>
</nav>

<script>
document.addEventListener("DOMContentLoaded", function(){

  const hamburger = document.querySelector(".hamburger");
  const navBar = document.querySelector(".nav-bar");

  hamburger.addEventListener("click", function(){
    navBar.classList.toggle("active");
  });

  const searchInput = document.getElementById("live-search");
  const resultsBox = document.getElementById("search-results");

  searchInput.addEventListener("keyup", function(){
    let query = this.value;

    if(query.length < 2){
      resultsBox.style.display = "none";
      return;
    }

    fetch("<?php echo admin_url('admin-ajax.php'); ?>?action=live_search&term=" + query)
      .then(response => response.text())
      .then(data => {
        resultsBox.innerHTML = data;
        resultsBox.style.display = "block";
      });
  });

});

function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'en',
    includedLanguages: 'si,ta,en',
    layout: google.translate.TranslateElement.InlineLayout.HORIZONTAL
  }, 'google_translate_element');
}
</script>

<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<?php wp_footer(); ?>
</body>
</html>