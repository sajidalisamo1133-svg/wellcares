async function loadTracker() {
  let res = await fetch("https://disease.sh/v3/covid-19/all");
  let data = await res.json();

  document.getElementById("cases").innerText = data.cases.toLocaleString();
  document.getElementById("recovered").innerText = data.recovered.toLocaleString();
  document.getElementById("deaths").innerText = data.deaths.toLocaleString();
}

loadTracker();

// faqs 
// silder
let index = 0;
const slides = document.querySelectorAll(".faq-slide");
const dots = document.querySelectorAll(".dot");

function showSlide(i) {
  slides.forEach(s => s.classList.remove("active"));
  dots.forEach(d => d.classList.remove("active"));

  slides[i].classList.add("active");
  dots[i].classList.add("active");
}

function goSlide(i) {
  index = i;
  showSlide(index);
}

function autoSlide() {
  index++;
  if (index >= slides.length) index = 0;
  showSlide(index);
}

setInterval(autoSlide, 4000);
showSlide(index);

// signup & login form
let drawer = document.getElementById("authDrawer");
let overlay = document.getElementById("overlay");

document.getElementById("userIcon").onclick = () => {
  drawer.classList.add("active");
  overlay.classList.add("active");
};

document.getElementById("closeBtn").onclick = closeDrawer;
overlay.onclick = closeDrawer;

function closeDrawer(){
  drawer.classList.remove("active");
  overlay.classList.remove("active");
}

function showForm(type){
  let login = document.getElementById("login");
  let signup = document.getElementById("signup");
  let btns = document.querySelectorAll(".tabs button");

  btns.forEach(b => b.classList.remove("active"));

  if(type === "login"){
    login.classList.add("active");
    signup.classList.remove("active");
    btns[0].classList.add("active");
  } else {
    signup.classList.add("active");
    login.classList.remove("active");
    btns[1].classList.add("active");
  }
}
// Form//
function togglePanel() {
  document.getElementById("userPanel").classList.add("active-panel");
}

function closePanel() {
  document.getElementById("userPanel").classList.remove("active-panel");
}

function switchForm(id) {
  let forms = document.querySelectorAll(".form-box");
  let btns = document.querySelectorAll(".switch");

  forms.forEach(f => f.classList.remove("active-box"));
  btns.forEach(b => b.classList.remove("active-btn"));

  document.getElementById(id).classList.add("active-box");

  event.target.classList.add("active-btn");
}
// cart  
let cart = [];

// OPEN / CLOSE
function openCartPro() {
  document.getElementById("cartDrawerPro").classList.add("active");
}
function closeCartPro() {
  document.getElementById("cartDrawerPro").classList.remove("active");
}

// ADD TO CART
function addToCartPro(name, price, img) {
  let item = cart.find(p => p.name === name);

  if (item) {
    item.qty++;
  } else {
    cart.push({ name, price, img, qty: 1 });
  }

  updateCartPro();
}

// UPDATE CART UI
function updateCartPro() {
  let container = document.getElementById("cartItemsPro");
  let total = 0;
  container.innerHTML = "";

  if (cart.length === 0) {
    document.getElementById("cartEmptyPro").style.display = "block";
  } else {
    document.getElementById("cartEmptyPro").style.display = "none";
  }

  cart.forEach((item, index) => {
    total += item.price * item.qty;

    container.innerHTML += `
      <div class="cart-item-pro">
        <img src="${item.img}">
        <div>
          <h4>${item.name}</h4>
          <p>$${item.price}</p>

          <div class="qty-controls">
            <button onclick="changeQty(${index}, -1)">-</button>
            <span>${item.qty}</span>
            <button onclick="changeQty(${index}, 1)">+</button>
          </div>

          <div class="remove-btn" onclick="removeItem(${index})">
            Remove
          </div>
        </div>
      </div>
    `;
  });

  document.getElementById("cartTotalPro").innerText = total;
  document.getElementById("cartCountPro").innerText = cart.length;
}

// CHANGE QTY
function changeQty(index, change) {
  cart[index].qty += change;

  if (cart[index].qty <= 0) {
    cart.splice(index, 1);
  }

  updateCartPro();
}

// REMOVE
function removeItem(index) {
  cart.splice(index, 1);
  updateCartPro();
}


let searchTimeout;

function performSearch() {
    const query = document.getElementById('liveSearchInput').value;
    if(query.length < 2) {
        document.getElementById('liveSearchResults').style.display = 'none';
        return;
    }
    
    const resultsDiv = document.getElementById('liveSearchResults');
    resultsDiv.style.display = 'block';
    resultsDiv.innerHTML = '<div class="search-loading">Searching...</div>';
    
    fetch(`search_ajax.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            if(data.length === 0) {
                resultsDiv.innerHTML = '<div class="search-loading">No results found</div>';
                return;
            }
            
            resultsDiv.innerHTML = data.map(item => `
                <div class="live-search-item" onclick="window.location.href='${item.link}'">
                    <h4>${item.name}</h4>
                    <p>${item.type}: ${item.description.substring(0, 100)}...</p>
                </div>
            `).join('');
        })
        .catch(error => {
            resultsDiv.innerHTML = '<div class="search-loading">Error searching</div>';
        });
}

// Live search on input
document.getElementById('liveSearchInput').addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(performSearch, 300);
});

// Close results when clicking outside
document.addEventListener('click', function(e) {
    if(!e.target.closest('.search-box')) {
        document.getElementById('liveSearchResults').style.display = 'none';
    }
});
// Cart functions with PHP backend
let cart = [];

function loadCartFromServer() {
    fetch('cart.php?action=get')
        .then(response => response.json())
        .then(data => {
            cart = data.cart;
            updateCartCount();
            if (document.getElementById('cartDrawerPro').classList.contains('open')) {
                displayCartItems();
            }
        })
        .catch(error => console.error('Error loading cart:', error));
}

function saveCartToServer() {
    // Cart is automatically saved on each action
    // This function is for reference only
}

function updateCartCount() {
    const count = cart.reduce((total, item) => total + item.quantity, 0);
    const countSpan = document.getElementById('cartCountPro');
    if (countSpan) countSpan.innerText = count;
}

function addToCartPro(name, price, image) {
    fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=add&name=${encodeURIComponent(name)}&price=${price}&image=${encodeURIComponent(image)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cart = data.cart;
            updateCartCount();
            
            // Show notification
            const btn = event.target;
            const originalText = btn.innerText;
            btn.innerText = 'Added!';
            setTimeout(() => btn.innerText = originalText, 1000);
            
            // If cart is open, refresh display
            if (document.getElementById('cartDrawerPro').classList.contains('open')) {
                displayCartItems();
            }
        }
    })
    .catch(error => console.error('Error:', error));
}

function openCartPro() {
    document.getElementById('cartDrawerPro').classList.add('open');
    document.getElementById('cartOverlay').classList.add('open');
    loadCartFromServer();
}

function closeCartPro() {
    document.getElementById('cartDrawerPro').classList.remove('open');
    document.getElementById('cartOverlay').classList.remove('open');
}

function displayCartItems() {
    const container = document.getElementById('cartItemsPro');
    const emptyDiv = document.getElementById('cartEmptyPro');
    const footer = document.querySelector('.cart-footer-pro');
    const totalSpan = document.getElementById('cartTotalPro');
    
    if (!cart || cart.length === 0) {
        container.innerHTML = '';
        emptyDiv.style.display = 'block';
        footer.style.display = 'none';
        return;
    }
    
    emptyDiv.style.display = 'none';
    footer.style.display = 'block';
    
    let html = '';
    let total = 0;
    
    cart.forEach((item, index) => {
        const itemTotal = parseFloat(item.price) * item.quantity;
        total += itemTotal;
        html += `
            <div class="cart-item-pro">
                <img src="${item.image}" onerror="this.src='images/product__02-400x400.jpg'">
                <div style="flex:1">
                    <h4>${item.product_name}</h4>
                    <p>$${parseFloat(item.price).toFixed(2)}</p>
                    <div class="qty-controls">
                        <button onclick="updateQuantity(${index}, ${item.quantity - 1})">-</button>
                        <span>${item.quantity}</span>
                        <button onclick="updateQuantity(${index}, ${item.quantity + 1})">+</button>
                    </div>
                </div>
                <button class="remove-btn" onclick="removeFromCart(${index})">🗑</button>
            </div>
        `;
    });
    
    container.innerHTML = html;
    totalSpan.innerText = total.toFixed(2);
}

function updateQuantity(index, newQty) {
    if (newQty < 1) {
        removeFromCart(index);
        return;
    }
    
    fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=update&index=${index}&quantity=${newQty}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cart = data.cart;
            updateCartCount();
            displayCartItems();
        }
    });
}

function removeFromCart(index) {
    fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=remove&index=${index}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cart = data.cart;
            updateCartCount();
            displayCartItems();
        }
    });
}

function checkout() {
    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
    alert('Thank you for shopping! Total: $' + document.getElementById('cartTotalPro').innerText);
    // Clear cart after checkout
    fetch('cart.php?action=clear')
        .then(response => response.json())
        .then(data => {
            cart = [];
            updateCartCount();
            displayCartItems();
            closeCartPro();
        });
}

// Load cart on page load
document.addEventListener('DOMContentLoaded', function() {
    loadCartFromServer();
});

// FAQ Slider Function
function goSlide(index) {
    const slides = document.querySelectorAll('.faq-slide');
    const dots = document.querySelectorAll('.dot');
    
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
    });
    
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
    });
}

// Search Function
function performSearch() {
    const query = document.getElementById('liveSearchInput').value.trim();
    const resultsDiv = document.getElementById('liveSearchResults');
    
    if (!query) {
        resultsDiv.classList.remove('active');
        return;
    }
    
    const products = [
        { name: 'Face Shield', type: 'product', price: '$25.00', link: '#shop' },
        { name: 'Fancy Face Mask', type: 'product', price: '$15.00', link: '#shop' }
    ];
    
    const content = [
        { name: 'COVID-19 Symptoms', type: 'symptom', link: '#symptoms' },
        { name: 'How to prevent COVID-19', type: 'prevention', link: '#prevention' },
        { name: 'Hand washing steps', type: 'handwash', link: '.handwash' },
        { name: 'What is coronavirus?', type: 'faq', link: '#faqs' }
    ];
    
    const allItems = [...products, ...content];
    const results = allItems.filter(item => 
        item.name.toLowerCase().includes(query.toLowerCase())
    );
    
    if (results.length === 0) {
        resultsDiv.innerHTML = '<div class="search-result-item">No results found</div>';
        resultsDiv.classList.add('active');
        return;
    }
    
    let html = '';
    results.forEach(item => {
        html += `
            <div class="search-result-item" onclick="window.location.href='${item.link}'">
                <div class="result-type">${item.type}</div>
                <div class="result-name">${item.name}</div>
                ${item.price ? `<div>${item.price}</div>` : ''}
            </div>
        `;
    });
    resultsDiv.innerHTML = html;
    resultsDiv.classList.add('active');
}

// Close search on click outside
document.addEventListener('click', function(e) {
    const searchBox = document.querySelector('.search-box');
    if (searchBox && !searchBox.contains(e.target)) {
        document.getElementById('liveSearchResults').classList.remove('active');
    }
});

// Fetch COVID stats
fetch('https://disease.sh/v3/covid-19/all')
    .then(res => res.json())
    .then(data => {
        document.getElementById('cases').innerText = data.cases?.toLocaleString() || '0';
        document.getElementById('recovered').innerText = data.recovered?.toLocaleString() || '0';
        document.getElementById('deaths').innerText = data.deaths?.toLocaleString() || '0';
    })
    .catch(() => {
        document.getElementById('cases').innerText = '676,609,955';
        document.getElementById('recovered').innerText = '648,809,647';
        document.getElementById('deaths').innerText = '6,881,955';
    });
    
