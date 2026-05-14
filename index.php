
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="icon" href=".//frontend/images/animation virus.png">
  <title>wellcare Center</title>
  <link rel="stylesheet" href="./frontend/css/styles.css">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<style>
 
</style>
<body>
  <nav>
    <a href="index.php"><img src="./frontend/images/animation virus.png" alt="logo" id="logo_1"></a>
    <a href="index.php">
      <h3>WELLCARE CENTER</h3>
    </a>
    <div>
        <a href="index.php">HOME</a>
    <a href="#about">ABOUT</a>
    <a href="#symptoms">SYMPTOMS</a>
    <a href="#prevention">PREVENTION</a>
    <a href="#faqs">FAQS</a>
    <a href="#shop">SHOP</a>
    <a href="javascript:void(0)" onclick="openCartPro()">
  <i class="fas fa-shopping-cart"></i>
  <span id="cartCountPro"></span>
</a>
  <a href="./frontend/login.php">
  <i class="ri-user-line"></i>
</a>

</div>

    <!-- Animated Search Bar -->
  <div class="search-box">
    <input type="text" id="liveSearchInput" placeholder="Search..." autocomplete="off">
    <button type="button" onclick="performSearch()">Go</button>
    <div id="liveSearchResults" class="live-search-results"></div>
</div>
</div>
  </nav>
  <section class="covid-section">
    <!-- Left Side Text -->
    <div class="covid-text">
      <p class="banner-subtitle">ONE ENEMY, WHOLE WORLD IS FIGHTING WITH</p>
      <h1 class="banner-title">COVID-19</h1>

      <p>
        The Coronavirus (COVID-19) was first reported in Wuhan, Hubei, China in December 2019.
        The outbreak was later recognised as a pandemic by the WHO.
      </p>
      <a href="#prevention" class="btn">PREVENTION &amp; CURE</a>
    </div>

    <!-- Right Side Main Virus -->
  <div id="covid-section-right">
    <img id="img_1" src="./frontend/images/animation virus.png">
  <img class="covid-image" src="./frontend/images/virus_modal.png" alt="">
    <img id="img_2" src="./frontend/images/animation virus.png">
  </div>

  </section>
  <section class="tracker-section">
  <div class="container">
    <div class="tracker-cards">
      
      <div class="tracker-card0">
        
  <div class="tracker-header">
  <div class="bell-icon">
    <i class="fas fa-bell"></i>
  </div>
  <div class="tracker-text">
    WORLDWIDE LIVE UPDATE TRACKER
  </div>
</div>
      </div>
      <div class="tracker-card">
        <p>Confirmed Cases</p>
        <h2 id="cases">0</h2>
      </div>

      <div class="tracker-card">
        <p>Total Recovered</p>
        <h2 id="recovered">0</h2>
      </div>

      <div class="tracker-card">
        <p>Total Deaths</p>
        <h2 id="deaths">0</h2>
      </div>
    </div>

  </div>
</section>
  <!-- ABOUT -->
  <section id="about">
  <div class="container">

    <p class="subtitle">ABOUT THE DISEASE</p>
    <h2 class="title">WHAT IS CORONA VIRUS ?</h2>

    <div class="about">

      <!-- LEFT -->
      <div class="about-text">
        <p class="para">
          Coronaviruses are a type of virus. There are many different kinds,
          and some cause disease. A newly identified type has caused a recent
          outbreak of respiratory illness now called COVID-19.
        </p>

        <div class="about-list">
          <div class="list-item">
            <i class="ri-check-line"></i>
            <span>Middle East respiratory syndrome (MERS)</span>
          </div>

          <div class="list-item">
            <i class="ri-check-line"></i>
            <span>Severe acute respiratory syndrome (SARS)</span>
          </div>
        </div>
      </div>

      <!-- RIGHT -->
      <div class="about-img">
  <div class="img-box">

    <img src="./frontend/images/faq__07.jpg" alt="">

    <!-- PLAY BUTTON -->
    <div class="play-btn">
      <a id="aplay" href="https://youtu.be/5DGwOJXSxqg?si=WPUDM4RuveqGUs9C" target="_blank"><i class="ri-play-fill"></i></a>
    </div>

  </div>
</div>
    </div>
  </div>


  <section id="spread">
    <div class="container">

      <p class="subtitle">HOW DOES CORONA VIRUS SPREAD?</p>
      <h2 class="title">HOW IT SPREADS</h2>

      <div class="spread-grid">

        <!-- CARD 1 -->
        <div class="spread-card">
          <img src="./frontend/images/card1.jpg" alt="">
          <div class="card-content">
            <h3>Human Contact</h3>
            <p>
              COVID-19 is thought to spread mainly through close contact from person-to-person
              in respiratory droplets from someone who is infected. People who are infected with coronavirus
              often have symptoms of illness.
            </p>
          </div>
        </div>

        <!-- CARD 2 -->
        <div class="spread-card">
          <img src="./frontend/images/card2.jpg" alt="">
          <div class="card-content">
            <h3>Contaminated Objects</h3>
            <p>
              It may be possible that a person can get COVID-19 by touching a surface or object that has the virus on
              it and then touching their own mouth, nose, or possibly their eyes.
              This is not thought to be the main way the virus spreads.
            </p>
          </div>
        </div>

        <!-- CARD 3 -->
        <div class="spread-card">
          <img src="./frontend/images/card3.jpg" alt="">
          <div class="card-content">
            <h3>Social Gathering</h3>
            <p>
              If an infected person coughs or sneezes their droplets can infect people nearby.
              That’s why it’s important to avoid close contact with others. Understand that people may be infected and
              have only to no symptoms at all.
            </p>
          </div>
        </div>

      </div>

    </div>
  </section>
</section>

<section class="hygiene-banner">
  <div class="banner-container">
    
    <h2>
      It’s crucial to practice good hygiene, respiratory etiquette and social and physical distancing.
    </h2>

    <a href="https://www.cdc.gov/coronavirus/2019-ncov/daily-life-coping/index.html" class="hygiene-btn" target="_blank">
      <i class="ri-user-line"></i> HYGIENE PRACTICE
    </a>

  </div>
</section>

  <section class="symptoms" id="symptoms">
    <h3 class="card_h3">YOU MIGHT BE INFECTED?</h3>
    <h1>KNOWN COVID-19 SYMPTOMS</h1>

    <div class="cards">

      <div class="card">
        <div class="icon"><i class="ri-lungs-fill"></i></div>
        <h3>Shortness of Breath</h3>
        <p>One of the symptoms of COVID-19 is shortness of breath. Cases of breath is less common than fever and cough.
        </p>
      </div>

      <div class="card">
        <div class="icon"><i class="fas fa-head-side-virus"></i></div>
        <h3>Sore Throat</h3>
        <p>A sore throat is one of the early, mild symptoms of coronavirus. If you suddenly develop a sore throat, it's
          best to self-isolate for 14 days as precaution.</p>
      </div>

      <div class="card">
        <div class="icon"><i class="fas fa-head-side-cough"></i></i> </div>
        <h3>Cough</h3>
        <p>Continuous cough – this means coughing a lot for more than an hour, or 3 or more coughing episodes in 24
          hours (if you usually have a cough, it may be worse).</p>
      </div>

      <div class="card">
        <div class="icon"><i class="ri-thermometer-fill"></i></div>
        <h3>Fever</h3>
        <p>High temperature – this means you feel hot to touch on your chest or back (you do not need to measure your
          temperature). It is best to seek medical care early.</p>
      </div>

      <div class="card">
        <div class="icon"><i class="fas fa-brain"></i></div>
        <h3>Headache</h3>
        <p>A headache isn't a common symptom of the virus, but about 14% of people infected with corona have experienced
          it. It can be pretty intense in nature.</p>
      </div>

    </div>
  </section>

<section class="prevention-section" id="prevention">
      <p class="prevention-subtitle">HOW TO PREVENT & CURE CORONA VIRUS?</p>
    <h1 class="prevention-title">COVID-19 PREVENTIONS</h1>

      <div class="slider">
        <div class="slider-track">
          <!-- ORIGINAL -->
         <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-home"></i>
        </div>
        <h3>Stay Home</h3>
        <p>Stay home helps you stay safe by not getting affected by meeting any infected person in contact.</p>
      </div>
         
        <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-head-side-mask"></i>
        </div>
        <h3>Use Face Mask </h3>
        <p>Cover mouth and nose with mask and make sure there are no gaps between your face and the mask.</p>
      </div>
        
       <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-people-arrows"></i>
        </div>
        <h3>Maintain Social Distance</h3>
        <p>Regular handwashing is one of the best ways to remove germs, avoid getting sick, and prevent the spread.</p>
      </div>
      
        <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-users-slash"></i>
        </div>
        <h3>Avoid Human Interaction</h3>
        <p>COVID-19 is thought to spread mainly through close contact from person-to-person in respiratory droplets.</p>
      </div>

      <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-hands-wash"></i>
        </div>
        <h3>Regular Hands Hygiene</h3>
        <p>Regular handwashing is one of the best ways to remove germs, avoid getting sick, and prevent the spread.</p>
      </div>
              <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-users-slash"></i>
        </div>
        <h3>Avoid Social Gatherings</h3>
        <p>If an infected person coughs or sneezes, their infected droplets can infect many people nearby.</p>
      </div>  
       <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-home"></i>
        </div>
        <h3>Stay Home</h3>
        <p>Stay home helps you stay safe by not getting affected by meeting any infected person in contact.</p>
      </div>
         
        <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-head-side-mask"></i>
        </div>
        <h3>Use Face Mask </h3>
        <p>Cover mouth and nose with mask and make sure there are no gaps between your face and the mask.</p>
      </div>
        
       <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-people-arrows"></i>
        </div>
        <h3>Maintain Social Distance</h3>
        <p>Regular handwashing is one of the best ways to remove germs, avoid getting sick, and prevent the spread.</p>
      </div>
      
        <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-users-slash"></i>
        </div>
        <h3>Avoid Human Interaction</h3>
        <p>COVID-19 is thought to spread mainly through close contact from person-to-person in respiratory droplets.</p>
      </div>

      <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-hands-wash"></i>
        </div>
        <h3>Regular Hands Hygiene</h3>
        <p>Regular handwashing is one of the best ways to remove germs, avoid getting sick, and prevent the spread.</p>
      </div>
              <div class="prevention-card">
        <div class="prevention-icon">
          <i class="fas fa-users-slash"></i>
        </div>
        <h3>Avoid Social Gatherings</h3>
        <p>If an infected person coughs or sneezes, their infected droplets can infect many people nearby.</p>
      </div>  
      
        
      </div>
    </section>
    <section class="handwash">
  <div class="overlay ">

    <!-- Play Button -->
   <a href="https://youtu.be/5DGwOJXSxqg?si=Ez2j_3uljHkusBy0" target="_blank" p> <div class="play-btn">
      <i class="fa-solid fa-play"></i>
    </div></a>

    <h1>PERFECT HAND WASH</h1>
    <p>
      The most effective ways to protect yourself and others against
      coronavirus (COVID-19) are to frequently clean your hands for 20 seconds.
    </p>


    <!-- Steps Icons -->
    <div class="steps">

      <div class="step">
        <i class=""><img class="iocn_steps" src="./frontend/images/handwash__01.png" alt=""></i>
        <span>Soap on hand</span>
      </div>

      <div class="step">
        <i class=""><img class="iocn_steps" src="./frontend/images/handwash__02.png" alt=""></i>
        <span>Rub both hands</span>
      </div>

      <div class="step">
        <i class=""><img class="iocn_steps" src="./frontend/images/handwash__03.png" alt="Thumb to thumb"></i>
        <span>Thumb to thumb</span>
      </div>

      <div class="step">
        <i class=""><img class="iocn_steps" src="./frontend/images/handwash__04.png" alt="Fingers to fingers"></i>
        <span>Fingers to fingers</span>
      </div>

      <div class="step">
        <i class=""><img class="iocn_steps" src="./frontend/images/handwash__05.png" alt="Wash under water"></i>
        <span>Wash under water</span>
      </div>

      <div class="step">
        <i class=""><img class="iocn_steps" src="./frontend/images/handwash__06.png" alt="Dry with tissue"></i>
        <span>Dry with tissue</span>
      </div>

    </div>
  </div>
</section>
<section class="treatment-section">
  <div class="treatment-container">

    <!-- LEFT -->
    <div class="treatment-text">
      <h1>COVID-19 TREATMENTS</h1>

      <p>
       To date, there is no vaccine and no specific antiviral medicine to prevent or 
       treat COVID-2019. However, those affected should receive care to relieve symptoms.
        People with serious illness 
       should be hospitalised. Most patients recover thanks to supportive care.
      </p>

      <div class="treatment-cards">
        <div class="t-card">
          <h2>0</h2>
          <span>Vaccines</span>
          <p>Currently under development</p>
        </div>

        <div class="t-card">
          <h2>$0</h2>
          <span>Fund Pledged</span>
          <p>For vaccine research & dev</p>
        </div>
      </div>

      <div class="treatment-note">
        ⚠ They are being tested through clinical trials. WHO is coordinating efforts.
      </div>
    </div>

    <!-- RIGHT -->
    <div class="treatment-img">
      <img src="./frontend/images/testing_lab__01.jpg" alt="">
    </div>

  </div>
</section>
<section class="faq-section" id="faqs">

  <div class="faq-heading">
    <h5>WHAT YOU NEED TO KNOW ABOUT THE COVID-19</h5>
    <h2>FREQUENTLY ASKED QUESTIONS</h2>
  </div>

  <div class="faq-slider">

    <div class="faq-slide active">
      <div class="faq-content">
        <h3>How can people help stop COVID-19?</h3>
        <p>People can fight stigma by providing social support in situations where you notice this is occurring. Stigma affects the emotional or mental health of stigmatized groups and the communities they live in. Stopping stigma is important to making communities and community members resilient. See resources on mental health and coping during COVID-19.</p>
      </div>
      <div class="faq-icon">
        <i class="fas fa-shield-virus"></i>
      </div>
    </div>

    <div class="faq-slide">
      <div class="faq-content">
        <h3>What is novel coronavirus?</h3>
        <p>A novel coronavirus is a new coronavirus that has not been previously identified. The virus causing coronavirus disease 2019 (COVID-19), is not the same as the coronaviruses that commonly circulate among humans and cause mild illness, like the common cold. Patients with coronavirus COVID-19 will be evaluated and cared for differently than patients with common coronavirus diagnosis.</p>
      </div>
      <div class="faq-icon">
        <i class="fas fa-virus"></i>
      </div>
    </div>

    <div class="faq-slide">
      <div class="faq-content">
        <h3>How does virus spread?</h3>
        <p>The virus that causes COVID-19 is thought to spread mainly from person to person, mainly through respiratory droplets produced when an infected person coughs or sneezes. These droplets can land in the mouths or noses of people who are nearby or possibly be inhaled into the lungs. Spread is more likely when people are in close contact with one another (within about 6 feet).</p>
      </div>
      <div class="faq-icon">
        <i class="fas fa-lungs-virus"></i>
      </div>
    </div>

    <div class="faq-slide">
      <div class="faq-content">
        <h3>What is the source of virus?</h3>
        <p>COVID-19 is caused by a coronavirus called SARS-CoV-2. Coronaviruses are a large family of viruses that are common in people and many different species of animals, including camels, cattle, cats, and bats. Rarely, animal coronaviruses can infect people and then spread between people. This occurred with MERS-CoV and SARS-CoV, and now with the virus that causes COVID-19.</p>
      </div>
      <div class="faq-icon">
        <i class="fas fa-biohazard"></i>
      </div>
    </div>

  </div>

  <div class="faq-dots">
    <span class="dot active" onclick="goSlide(0)"></span>
    <span class="dot" onclick="goSlide(1)"></span>
    <span class="dot" onclick="goSlide(2)"></span>
    <span class="dot" onclick="goSlide(3)"></span>
  </div>
<section class="contact-section">
  <div class="contact-container">

    <!-- LEFT SIDE -->
    <div class="contact-info">
      <h2>HOW WE CAN HELP?</h2>
      <p>
        Have a new question beyond this FAQs? Call Us, Email Us or use below form
        to ask us about any of your doubt, we respond in 24 hours.
      </p>

      <div class="info-box">
        <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
        <div>
          <h4>OUR LOCATION</h4>
          <p>Karachi, Pakistan</p>
        </div>
      </div>

      <div class="info-box">
        <div class="icon"><i class="fas fa-phone"></i></div>
        <div>
          <h4>24/7 SUPPORT</h4>
          <p>+92 02861947 Corona-help</p>
        </div>
      </div>

      <div class="info-box">
        <div class="icon"><i class="fas fa-envelope"></i></div>
        <div>
          <h4>EMAIL US</h4>
          <p>wellcarecenter.com & support@wellcarecenter.com</p>
        </div>
      </div>
    </div>

    <!-- RIGHT SIDE FORM -->
    <div class="contact-form">
      <form>
        <div class="form-row">
          <input type="text" placeholder="Name*" required>
          <input type="email" placeholder="Email*" required>
        </div>

        <div class="form-row">
          <input type="text" placeholder="Phone No.">
          <input type="text" placeholder="Zipcode">
        </div>

        <textarea placeholder="Write your question" rows="6"></textarea>

        <button type="submit">SUBMIT NOW</button>
      </form>
    </div>

  </div>
</section>
</section>
<section class="shop-section" id="shop">
  <div class="container">

    <p class="shop-subtitle">COVID-19 PROTECTION KITS</p>
    <h2 class="shop-title">SHOP PRODUCTS</h2>

    <div class="shop-grid">

      <!-- CARD 1 -->
      <div class="product-card">
        <img src="./frontend/images/product__02-400x400.jpg" alt="">
        <h3>Face Shield</h3>
        <p class="price">$25.00</p>
        <button onclick="addToCartPro('Face Shield', 25, './frontend/images/product__02-400x400.jpg')">
  Add to Cart
</button>
      </div>

      <!-- CARD 2 -->
      <div class="product-card">
        <span class="sale">Sale!</span>
        <img src="./frontend/images/product__06-400x400.jpg" alt="">
        <h3>Fancy Face Mask</h3>
        <p class="price">
          <span class="old">$19.00</span> $15.00
        </p>
        <button onclick="addToCartPro('Fancy Face Mask', 15, './frontend/images/product__06-400x400.jpg')">
  Add to Cart
</button>
      </div>
      
      <!-- CARD 3 -->
      <div class="product-card">
        <span class="sale">Sale!</span>
        <img src="./frontend/images/product__04-400x400.jpg" alt="">
        <h3>Fancy Face Mask</h3>
        <p class="price">
          <span class="old">$20.00</span> $18.00
        </p>
        <button onclick="addToCartPro('Fancy Face Mask', 18, './frontend/images/product__04-400x400.jpg')">
  Add to Cart
</button>
      </div>

      <!-- CARD 4 -->
      <div class="product-card">
        <img src="./frontend/images/product__05-400x400.jpg" alt="">
        <h3>Fancy Face Mask</h3>
        <p class="price">$11.05</p>
        <button onclick="addToCartPro('Fancy Face Mask', 11.05, './frontend/images/product__05-400x400.jpg')">
  Add to Cart
</button>
      </div>
<!-- CARD 5 -->
      <div class="product-card">
        <img src="./frontend/images/sanitizer.png" alt="Wellcare Hand Sanitizer">
        <h3>Hand Sanitizer</h3>
        <p class="price">$15.05</p>
        <button onclick="addToCartPro('Wellcare Hand Sanitizer', 15.05, './frontend/images/sanitizer.png')">
  Add to Cart
</button>
      </div>
      <!-- CARD 6 -->
      <div class="product-card">
        <span class="sale">Sale!</span>
        <img src="./frontend/images/Disposable Medical Gown.png" alt="Disposable Medical Gown">
        <h3>Disposable Medical Gown</h3>
        <p class="price">
          <span class="old">$18.00</span> $12.05
        </p>
        <button onclick="addToCartPro('Disposable Medical Gown', 12.05, './frontend/images/Disposable Medical Gown.png')">
  Add to Cart
</button>
      </div>
      <!-- CARD 7 -->
      <div class="product-card">
        <img src="./frontend/images/Nebulizer Machine.png" alt="Nebulizer Machine">
        <h3>Nebulizer Machine</h3>
        <p class="price">$39.99</p>
        <button onclick="addToCartPro('Nebulizer Machine', 39.99, './frontend/images/Nebulizer Machine.png')">
  Add to Cart
</button>
      </div>
      <!-- CARD 8 -->
      <div class="product-card">
        <span class="sale">Sale!</span>
        <img src="./frontend/images/Digital BP Monitor.png" alt="Digital BP Monitor">
        <h3>Digital BP Monitor</h3>
        <p class="price">
          <span class="old">$49.99</span>$39.00
        </p>
        <button onclick="addToCartPro('Digital BP Monitor', 39.00, './frontend/images/Digital BP Monitor.png')">
  Add to Cart
</button>
      </div>
    </div>

  </div>
</section>

<!-- AUTH PANEL -->
<div id="userPanel" class="side-panel">

  <div class="panel-top">
    <h2>Account</h2>
    <span onclick="closePanel()">✖</span>
  </div>

</div>
<!-- cart  -->
<!-- CART DRAWER -->
<div id="cartDrawerPro" class="cart-drawer-pro">

  <!-- HEADER -->
  <div class="cart-header-pro">
    <h3>Your Cart</h3>
    <span onclick="closeCartPro()">✕</span>
  </div>

  <!-- ITEMS -->
  <div id="cartItemsPro" class="cart-items-pro"></div>

  <!-- EMPTY STATE -->
  <div id="cartEmptyPro" class="cart-empty-pro">
    <i class="fas fa-shopping-cart"></i>
    <p>Your cart is empty</p>
  </div>

  <!-- FOOTER -->
  <div class="cart-footer-pro">
    <h4>Total: $<span id="cartTotalPro">0</span></h4>
    <button class="checkout-btn">Checkout</button>
  </div>

</div>
<!-- footer  -->
<footer class="footer">
  <div class="container footer-container">

    <!-- LEFT -->
    <div class="footer-col">
      <h5 class="logo">Wellcare Center</h5>
      <p>
        We provide trusted COVID-19 information, protection kits, and support to keep you safe.
      </p>

      <div class="socials">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
      </div>
    </div>

    <!-- LINKS -->
    <div class="footer-col">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#symptoms">Symptoms</a></li>
        <li><a href="#prevention">Prevention</a></li>
        <li><a href="#shop">Shop</a></li>
      </ul>
    </div>

    <!-- CONTACT -->
    <div class="footer-col">
      <h3>Contact</h3>
      <p><i class="fas fa-map-marker-alt"></i> Karachi, Pakistan</p>
      <p><i class="fas fa-phone"></i> +92 02861947</p>
      <p><i class="fas fa-envelope"></i> info@wellcarecenter.com</p>
    </div>

    <!-- MAP -->
    <div class="footer-col map">
      <h3>Our Location</h3>
      <iframe 
        src="https://maps.google.com/maps?q=karachi&t=&z=13&ie=UTF8&iwloc=&output=embed"
        frameborder="0"
        allowfullscreen="">
      </iframe>
    </div>

  </div>

  <!-- bottom -->
  <div class="footer-bottom">
    <p>© 2026 Wellcare Center. All Rights Reserved.</p>
  </div>
</footer>
  <script src="./java script files/index.js"></script>
  <script>
    // ========== CART FUNCTIONALITY ==========
    let cart = [];
    
    function loadCart() {
        let savedCart = localStorage.getItem('wellcareCart');
        if (savedCart) cart = JSON.parse(savedCart);
        updateCartDisplay();
    }
    
    function saveCart() {
        localStorage.setItem('wellcareCart', JSON.stringify(cart));
        updateCartDisplay();
    }
    
    window.addToCartPro = function(name, price, image) {
        let existing = cart.find(item => item.name === name);
        if (existing) existing.quantity++;
        else cart.push({ name: name, price: price, image: image, quantity: 1 });
        saveCart();
        alert(name + " added to cart! Price: $" + price);
    };
    
    function updateCartDisplay() {
        let cartCountSpan = document.getElementById('cartCountPro');
        let totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        if (cartCountSpan) cartCountSpan.textContent = totalItems;
        
        let cartItemsDiv = document.getElementById('cartItemsPro');
        let cartEmptyDiv = document.getElementById('cartEmptyPro');
        let cartTotalSpan = document.getElementById('cartTotalPro');
        
        if (cart.length === 0) {
            cartItemsDiv.innerHTML = '';
            if (cartEmptyDiv) cartEmptyDiv.style.display = 'block';
            if (cartTotalSpan) cartTotalSpan.textContent = '0';
        } else {
            if (cartEmptyDiv) cartEmptyDiv.style.display = 'none';
            let total = 0;
            cartItemsDiv.innerHTML = cart.map((item, index) => {
                total += item.price * item.quantity;
                return `<div class="cart-item-pro" style="display: flex; gap: 15px; margin-bottom: 15px; padding: 10px; background: #f8f9ff; border-radius: 10px;">
                    <img src="${item.image}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                    <div style="flex:1">
                        <h4 style="margin:0 0 5px">${item.name}</h4>
                        <p style="margin:0 0 5px; color:#2e26d5">$${item.price} x ${item.quantity}</p>
                        <div>
                            <button onclick="updateQuantity(${index}, ${item.quantity-1})" style="background:#2e26d5;color:#fff;border:none;padding:4px 10px;border-radius:5px;margin:2px;cursor:pointer">-</button>
                            <button onclick="updateQuantity(${index}, ${item.quantity+1})" style="background:#2e26d5;color:#fff;border:none;padding:4px 10px;border-radius:5px;margin:2px;cursor:pointer">+</button>
                            <button onclick="removeFromCart(${index})" style="background:#ff4444;color:#fff;border:none;padding:4px 10px;border-radius:5px;margin:2px;cursor:pointer">Remove</button>
                        </div>
                    </div>
                </div>`;
            }).join('');
            if (cartTotalSpan) cartTotalSpan.textContent = total.toFixed(2);
        }
    }
    
    window.updateQuantity = function(index, qty) {
        if (qty <= 0) cart.splice(index, 1);
        else cart[index].quantity = qty;
        saveCart();
    };
    
    window.removeFromCart = function(index) { cart.splice(index, 1); saveCart(); };
    window.openCartPro = function() { document.getElementById('cartDrawerPro').classList.add('active'); updateCartDisplay(); };
    window.closeCartPro = function() { document.getElementById('cartDrawerPro').classList.remove('active'); };
    window.checkout = function() {
        if (cart.length === 0) alert('Your cart is empty!');
        else { alert('Thank you for your order!\nTotal: $' + cart.reduce((s,i)=>s+(i.price*i.quantity),0).toFixed(2)); cart = []; saveCart(); closeCartPro(); }
    };
    
    // ========== SEARCH FUNCTIONALITY - COMPLETE WORKING ==========
    
    // Search function - searches everything on your website
    window.performSearch = function() {
        let searchInput = document.getElementById('liveSearchInput');
        let query = searchInput.value.trim().toLowerCase();
        let resultsDiv = document.getElementById('liveSearchResults');
        
        if (query.length < 2) {
            resultsDiv.style.display = 'none';
            return;
        }
        
        // Complete searchable content database
        let searchDatabase = [
            // Pages / Sections
            { title: "🏠 HOME", description: "Wellcare Center homepage with COVID-19 information", url: "index.html", category: "Page" },
            { title: "📖 ABOUT COVID-19", description: "Coronavirus information, MERS, SARS, virus details and origins", url: "#about", category: "Page" },
            { title: "🩺 COVID-19 SYMPTOMS", description: "Fever, cough, shortness of breath, sore throat, headache, loss of taste and smell", url: "#symptoms", category: "Page" },
            { title: "🛡️ PREVENTION", description: "Stay home, wear mask, social distance, wash hands, avoid gatherings", url: "#prevention", category: "Page" },
            { title: "❓ FAQS", description: "Frequently asked questions about coronavirus, how it spreads, source of virus", url: "#faqs", category: "Page" },
            { title: "🛍️ SHOP", description: "Buy face shields, face masks, protection kits", url: "#shop", category: "Page" },
            { title: "🧼 HAND WASH", description: "Perfect hand washing technique - soap, rub, thumb, fingers, water, dry", url: "#handwash", category: "Guide" },
            { title: "💊 TREATMENTS", description: "COVID-19 treatments, vaccines under development, supportive care", url: "#treatment", category: "Page" },
            { title: "📞 CONTACT", description: "24/7 support, Karachi Pakistan, phone +92 02861947, email support", url: "#contact", category: "Page" },
            
            // Products
            { title: "🛡️ FACE SHIELD", description: "Protective face shield for complete face coverage - Price: $25.00", url: "#shop", category: "Product", price: 25 },
            { title: "😷 FANCY FACE MASK", description: "Stylish protective face mask with filter - Price: $15.00 (Sale! Was $19)", url: "#shop", category: "Product", price: 15 },
            { title: "😷 PREMIUM FACE MASK", description: "High-quality reusable face mask - Price: $18.00 (Sale! Was $20)", url: "#shop", category: "Product", price: 18 },
            { title: "😷 BASIC FACE MASK", description: "Comfortable everyday protection mask - Price: $11.05", url: "#shop", category: "Product", price: 11.05 },
            
            // Symptoms in detail
            { title: "🤒 FEVER", description: "High temperature, feeling hot to touch on chest or back - one of the main COVID-19 symptoms", url: "#symptoms", category: "Symptom" },
            { title: "😤 SHORTNESS OF BREATH", description: "Difficulty breathing, less common than fever and cough but serious symptom", url: "#symptoms", category: "Symptom" },
            { title: "🤧 COUGH", description: "Continuous cough for more than an hour, or 3+ episodes in 24 hours", url: "#symptoms", category: "Symptom" },
            { title: "🤕 HEADACHE", description: "Persistent headache, about 14% of infected people experience it", url: "#symptoms", category: "Symptom" },
            { title: "😖 SORE THROAT", description: "Early mild symptom, self-isolate for 14 days as precaution", url: "#symptoms", category: "Symptom" },
            
            // Prevention in detail
            { title: "🏠 STAY HOME", description: "Stay home to avoid contact with infected people and reduce virus spread", url: "#prevention", category: "Prevention" },
            { title: "😷 USE FACE MASK", description: "Cover mouth and nose properly, no gaps between face and mask", url: "#prevention", category: "Prevention" },
            { title: "📏 SOCIAL DISTANCE", description: "Maintain 6 feet distance from others to prevent virus transmission", url: "#prevention", category: "Prevention" },
            { title: "🚫 AVOID GATHERINGS", description: "Avoid crowded places and large social gatherings", url: "#prevention", category: "Prevention" },
            { title: "🧴 WASH HANDS", description: "Regular handwashing for 20 seconds with soap and water", url: "#prevention", category: "Prevention" },
            
            // How it spreads
            { title: "👥 HUMAN CONTACT", description: "COVID-19 spreads through close person-to-person contact via respiratory droplets", url: "#spread", category: "Spread" },
            { title: "🖐️ CONTAMINATED OBJECTS", description: "Touching surfaces with virus then touching mouth, nose or eyes", url: "#spread", category: "Spread" },
            { title: "🎉 SOCIAL GATHERING", description: "Infected droplets can infect many people nearby in gatherings", url: "#spread", category: "Spread" },
            
            // FAQ Answers
            { title: "HOW TO STOP COVID-19?", description: "Fight stigma, provide social support, follow prevention guidelines, wear mask, wash hands", url: "#faqs", category: "FAQ" },
            { title: "WHAT IS NOVEL CORONAVIRUS?", description: "New coronavirus not previously identified, causes COVID-19 disease", url: "#faqs", category: "FAQ" },
            { title: "HOW DOES VIRUS SPREAD?", description: "Through respiratory droplets when infected person coughs or sneezes", url: "#faqs", category: "FAQ" },
            { title: "SOURCE OF VIRUS?", description: "SARS-CoV-2 virus, found in bats and other animals", url: "#faqs", category: "FAQ" },
            
            // Treatment info
            { title: "VACCINES", description: "Currently 0 vaccines are under development and clinical trials", url: "#treatment", category: "Treatment" },
            { title: "SUPPORTIVE CARE", description: "Patients receive care to relieve symptoms, most recover with supportive care", url: "#treatment", category: "Treatment" },
            
            // Contact info
            { title: "PHONE SUPPORT", description: "24/7 helpline: +92 02861947 for COVID-19 assistance", url: "#contact", category: "Contact" },
            { title: "EMAIL SUPPORT", description: "Email us at support@wellcarecenter.com for any questions", url: "#contact", category: "Contact" },
            { title: "LOCATION", description: "Wellcare Center is located in Karachi, Pakistan", url: "#contact", category: "Contact" }
        ];
        
        // Filter results based on search query
        let results = searchDatabase.filter(item => 
            item.title.toLowerCase().includes(query) || 
            item.description.toLowerCase().includes(query)
        );
        
        // Display results with nice styling
        if (results.length > 0) {
            resultsDiv.innerHTML = results.map(result => `
                <div class="live-search-item" onclick="window.location.href='${result.url}'" style="padding: 12px 15px; border-bottom: 1px solid #eee; cursor: pointer; transition: background 0.2s;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <h4 style="margin: 0 0 5px 0; color: #2e26d5; font-size: 14px;">${result.title}</h4>
                        ${result.price ? `<span style="color: #4c44ed; font-weight: bold; background: #eef0ff; padding: 2px 8px; border-radius: 15px; font-size: 12px;">$${result.price}</span>` : ''}
                        <span style="background: #ddd; padding: 2px 8px; border-radius: 15px; font-size: 10px; color: #666;">${result.category}</span>
                    </div>
                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #666;">${result.description.substring(0, 80)}${result.description.length > 80 ? '...' : ''}</p>
                </div>
            `).join('');
            resultsDiv.style.display = 'block';
        } else {
            resultsDiv.innerHTML = `
                <div style="padding: 20px; text-align: center; color: #999;">
                    <i class="fas fa-search" style="font-size: 30px; margin-bottom: 10px; display: block;"></i>
                    <strong>No results found for "${query}"</strong><br>
                    <small>Try searching: symptoms, prevention, face mask, fever, cough, shop</small>
                </div>
            `;
            resultsDiv.style.display = 'block';
        }
    };
    
    // Real-time search with debounce (300ms delay)
    document.addEventListener('DOMContentLoaded', function() {
        let searchInput = document.getElementById('liveSearchInput');
        let resultsDiv = document.getElementById('liveSearchResults');
        let searchTimeout;
        
        if (searchInput) {
            // Live search as user types
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                let query = this.value.trim();
                
                if (query.length < 2) {
                    resultsDiv.style.display = 'none';
                    return;
                }
                
                searchTimeout = setTimeout(() => {
                    window.performSearch();
                }, 300);
            });
            
            // Search on Enter key press
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    clearTimeout(searchTimeout);
                    window.performSearch();
                }
            });
            
            // Focus on search box - show results if has text
            searchInput.addEventListener('focus', function() {
                if (this.value.trim().length >= 2) {
                    window.performSearch();
                }
            });
        }
        
        // Close search results when clicking outside
        document.addEventListener('click', function(e) {
            let searchBox = document.querySelector('.search-box');
            if (searchBox && !searchBox.contains(e.target)) {
                resultsDiv.style.display = 'none';
            }
        });
        
        // Load cart
        loadCart();
        
        // Checkout button
        let checkoutBtn = document.querySelector('.checkout-btn');
        if (checkoutBtn) checkoutBtn.onclick = window.checkout;
        
        // Close cart when clicking outside
        document.addEventListener('click', function(e) {
            let cartDrawer = document.getElementById('cartDrawerPro');
            let cartButton = e.target.closest('[onclick="openCartPro()"]');
            if (cartDrawer && cartDrawer.classList.contains('active')) {
                if (!cartDrawer.contains(e.target) && !cartButton) {
                    cartDrawer.classList.remove('active');
                }
            }
        });
        
        // Fetch COVID-19 live data
        fetch('https://disease.sh/v3/covid-19/all')
            .then(response => response.json())
            .then(data => {
                document.getElementById('cases').textContent = data.cases?.toLocaleString() || 'N/A';
                document.getElementById('recovered').textContent = data.recovered?.toLocaleString() || 'N/A';
                document.getElementById('deaths').textContent = data.deaths?.toLocaleString() || 'N/A';
            })
            .catch(error => console.log('API error:', error));
        
        // Contact form handler
        let contactForm = document.querySelector('.contact-form form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                let name = this.querySelector('input[placeholder="Name*"]')?.value || '';
                alert('Thank you ' + name + '! Your message has been sent. We will respond within 24 hours.');
                this.reset();
            });
        }
    });
    
    // FAQ Slider
    let currentSlide = 0;
    let slides = document.querySelectorAll('.faq-slide');
    let dots = document.querySelectorAll('.faq-dots .dot');
    
    window.goSlide = function(index) {
        if (!slides.length) return;
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });
        currentSlide = index;
    };
    
    if (slides.length > 0) {
        setInterval(() => {
            let next = (currentSlide + 1) % slides.length;
            goSlide(next);
        }, 5000);
    }
    
    window.closePanel = function() {
        let panel = document.getElementById('userPanel');
        if (panel) panel.classList.remove('active-panel');
    };
</script>
</body>
</html>
