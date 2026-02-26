<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<style>
  .footer {
    background-color: #1a1a1a;
    color: #ffffff;
    padding: 60px 0 20px;
    font-family: 'Arial', sans-serif;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 40px;
    padding: 0 20px;
}

.footer-logo {
    font-size: 1.5rem;
    font-weight: bold;
    margin-bottom: 20px;
    letter-spacing: 1px;
}

.footer-logo span {
    color: #ffcc00; /* A "marvellous" gold accent */
}

.footer-col h3 {
    font-size: 1.1rem;
    margin-bottom: 20px;
    position: relative;
}

.footer-col ul {
    list-style: none;
    padding: 0;
}

.footer-col ul li {
    margin-bottom: 10px;
}

.footer-col ul li a {
    color: #bbbbbb;
    text-decoration: none;
    transition: 0.3s;
}

.footer-col ul li a:hover {
    color: #ffffff;
    padding-left: 5px;
}

.newsletter-form {
    display: flex;
    margin-top: 15px;
}

.newsletter-form input {
    padding: 10px;
    border: none;
    width: 70%;
    border-radius: 4px 0 0 4px;
}

.newsletter-form button {
    padding: 10px;
    background-color: #ffcc00;
    border: none;
    cursor: pointer;
    font-weight: bold;
    border-radius: 0 4px 4px 0;
}

.footer-bottom {
    text-align: center;
    margin-top: 50px;
    padding-top: 20px;
    border-top: 1px solid #333;
    color: #777;
    font-size: 0.9rem;
}
</style>
<body>

<!-- NAVBAR SECTION  -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#index.php">Marvellous Store</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent" aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="blogs.php">Blogs</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Shop</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Contact</a>
        </li>
      </ul>

      <div class="d-flex align-items-center">
        <form class="d-flex me-3" role="search">
          <input class="form-control me-2" type="search" placeholder="Search products..." aria-label="Search">
          <button class="btn btn-outline-light" type="submit">Search</button>
        </form>

        <a href="#" class="text-white position-relative">
          <i class="bi bi-cart4 fs-4 " style="font-size: 20px; background-color:white; color:white;"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            0
          </span>
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- HERO SECTION : SHORT WRITE UP  -->
<div class="container" style="margin-top: 80px;">
  
  <h3 class="border-bottom pb-2 mb-4 text-secondary">Pantry & Breakfast Essentials</h3>
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card h-100 border-primary shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Grains & Pasta</h5>
          <p class="card-text text-muted">Premium rice, pasta, noodles, and local grains for your daily meals.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 border-primary shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Oils & Seasoning</h5>
          <p class="card-text text-muted">Vegetable oils, salt, sugar, and a wide variety of spices and bouillons.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 border-primary shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Milk & Cereals</h5>
          <p class="card-text text-muted">Powdered and liquid milk, oats, cornflakes, and chocolate beverages.</p>
        </div>
      </div>
    </div>
  </div>

  <h3 class="border-bottom pb-2 mb-4 text-secondary">Home & Hygiene</h3>
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card h-100 border-success shadow-sm">
        <div class="card-body">
          <h5 class="card-title text-success">Laundry Care</h5>
          <p class="card-text text-muted">Detergent powders, laundry soaps, and fabric softeners.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 border-success shadow-sm">
        <div class="card-body">
          <h5 class="card-title text-success">Personal Hygiene</h5>
          <p class="card-text text-muted">Bath soaps, toothpaste, deodorants, and body lotions.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 border-success shadow-sm">
        <div class="card-body">
          <h5 class="card-title text-success">Dishwashing</h5>
          <p class="card-text text-muted">Liquid soaps, scouring pads, and kitchen cleaning supplies.</p>
        </div>
      </div>
    </div>
  </div>

  <h3 class="border-bottom pb-2 mb-4 text-secondary">Snacks & Refreshments</h3>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100 border-warning shadow-sm">
        <div class="card-body">
          <h5 class="card-title text-dark">Packaged Snacks</h5>
          <p class="card-text text-muted">Biscuits, crackers, chips, and sweets for all ages.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 border-warning shadow-sm">
        <div class="card-body">
          <h5 class="card-title text-dark">Bottled Drinks</h5>
          <p class="card-text text-muted">Chilled sodas, bottled water, and fruit juices.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 border-warning shadow-sm">
        <div class="card-body">
          <h5 class="card-title text-dark">Tea & Spreads</h5>
          <p class="card-text text-muted">Tea bags, coffee, jam, honey, and peanut butter.</p>
        </div>
      </div>
    </div>
  </div>

</div>
<!-- PANTRY AND BREAKFAST  -->
<div class="container mb-5">
  <h3 class="mb-4 text-primary"><i class="bi bi-basket"></i> Pantry & Breakfast</h3>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="images/d032516b7931458b6c1ec35cee2b7dea.jpg" class="card-img-top" alt="Rice">
        <div class="card-body">
          <h5 class="card-title">Premium Rice (5kg)</h5>
          <p class="card-text text-muted small">Long-grain parboiled rice, perfect for family meals.</p>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5">$12.00</span>
            <button class="btn btn-primary btn-sm">Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="images/5e5006bcfa2fdbde64804973ffce1873.jpg" class="card-img-top" alt="Oil">
        <div class="card-body">
          <h5 class="card-title">Vegetable Oil (2L)</h5>
          <p class="card-text text-muted small">Cholesterol-free refined vegetable oil for healthy cooking.</p>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5">$8.50</span>
            <button class="btn btn-primary btn-sm">Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="images/bd59cd5a015a50f14314c5f9ea8ed2df.jpg" class="card-img-top" alt="Cereal">
        <div class="card-body">
          <h5 class="card-title">Crispy Cornflakes</h5>
          <p class="card-text text-muted small">Crunchy golden cornflakes enriched with vitamins.</p>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5">$4.20</span>
            <button class="btn btn-primary btn-sm">Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- HOME AND HYGIENCE  -->
<div class="container mb-5">
  <h3 class="mb-4 text-success"><i class="bi bi-shield-check"></i> Home & Hygiene</h3>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="images/ea2ea8cafed393e986fa71883ed4ef52.jpg" class="card-img-top" alt="Detergent">
        <div class="card-body">
          <h5 class="card-title text-success">Power Detergent</h5>
          <p class="card-text text-muted small">Tough on stains, gentle on fabrics. Fresh lemon scent.</p>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5">$5.00</span>
            <button class="btn btn-success btn-sm">Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="images/dettol1.jpg" class="card-img-top" alt="Antiseptic">
        <div class="card-body" style="margin-top: 100px;">
          <h5 class="card-title text-success">Antiseptic Liquid</h5>
          <p class="card-text text-muted small">Multi-purpose protection for family hygiene and first aid.</p>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5">$6.30</span>
            <button class="btn btn-success btn-sm">Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="images/soap.jpg" class="card-img-top" alt="Soap">
        <div class="card-body">
          <h5 class="card-title text-success">Moisturizing Soap</h5>
          <p class="card-text text-muted small">Pack of 3 beauty bars for soft and glowing skin.</p>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5">$3.50</span>
            <button class="btn btn-success btn-sm">Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- SNACKS AND DRINKS  -->
<div class="container mb-5">
  <h3 class="mb-4 text-warning"><i class="bi bi-cup-straw"></i> Snacks & Drinks</h3>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-warning">
        <img src="images/lays.jpg" class="card-img-top" alt="Chips">
        <div class="card-body mt-5">
          <h5 class="card-title">Salted Potato Chips</h5>
          <p class="card-text text-muted small">Classic salted party pack. Perfect for sharing.</p>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5">$2.00</span>
            <button class="btn btn-warning btn-sm">Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-warning">
        <img src="images/five.jpg" class="card-img-top" alt="Juice">
        <div class="card-body">
          <h5 class="card-title">Orange Juice (1L)</h5>
          <p class="card-text text-muted small">100% natural fruit juice with no added sugar.</p>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5">$3.75</span>
            <button class="btn btn-warning btn-sm">Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-warning">
        <img src="images/biscola.jpg" class="card-img-top" alt="Cookies">
        <div class="card-body" style="margin-top: 180px;">
          <h5 class="card-title">Chocolate Cookies</h5>
          <p class="card-text text-muted small">Rich chocolate chip cookies, baked to perfection.</p>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5">$2.50</span>
            <button class="btn btn-warning btn-sm">Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- FOOTER SECTION  -->
 <footer class="footer">
    <div class="footer-container">
        <div class="footer-col">
            <h2 class="footer-logo">MARVELLOUS<span>STORE</span></h2>
            <p>Elevating your everyday essentials with quality and style. Experience the marvellous difference.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3>Shop</h3>
            <ul>
                <li><a href="#">New Arrivals</a></li>
                <li><a href="#">Best Sellers</a></li>
                <li><a href="#">Sale</a></li>
                <li><a href="#">Collections</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Support</h3>
            <ul>
                <li><a href="#">Shipping Policy</a></li>
                <li><a href="#">Returns & Exchanges</a></li>
                <li><a href="#">FAQs</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Stay Marvellous</h3>
            <p>Subscribe to get special offers and first look at new products.</p>
            <form class="newsletter-form">
                <input type="email" placeholder="Email Address" required>
                <button type="submit">Join</button>
            </form>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 Marvellous Store. All rights reserved.</p>
    </div>
</footer>
</body>

<!-- JQUERY FUNCTION  -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  $(document).ready(function() {
      $('.navbar-toggler').click(function() {
          $('#navContent').collapse('toggle');
      });
      // When any link inside the nav menu is clicked
    $('.nav-menu a').on('click', function() {
        // Remove the 'active' or 'open' class that shows the menu
        $('.nav-menu').removeClass('active');
        
        // Also revert the hamburger icon animation if you have one
        $('.hamburger').removeClass('is-active');
    });
  });
</script>
</html>