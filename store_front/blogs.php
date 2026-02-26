<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog | Marvellous Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
   /* 1. RESET & BASE STYLES */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --primary-gold: #ffcc00;
    --dark-bg: #1a1a1a;
    --text-gray: #777;
    --white: #ffffff;
    --off-white: #f9f9f9;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: #333;
    background-color: var(--white);
}

/* 2. NAVIGATION STYLES */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--dark-bg);
    padding: 1rem 5%;
    color: var(--white);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo {
    font-size: 1.5rem;
    font-weight: 800;
    letter-spacing: 1px;
}

.logo span {
    color: var(--primary-gold);
}

.nav-menu {
    display: flex;
    list-style: none;
}

.nav-menu li a {
    color: var(--white);
    text-decoration: none;
    padding: 10px 20px;
    transition: 0.3s;
}

.nav-menu li a:hover {
    color: var(--primary-gold);
}

/* 3. BLOG PAGE LAYOUT */
.blog-hero {
    background: #f0f0f0;
    text-align: center;
    padding: 60px 20px;
}

.blog-container {
    max-width: 1200px;
    margin: 40px auto;
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    padding: 0 20px;
}

.blog-post {
    flex: 2;
    min-width: 300px;
}

.featured-image {
    width: 100%;
    height: auto;
    border-radius: 12px;
    margin-bottom: 20px;
}

/* 4. SIDEBAR / SHOPPING CARD */
.sidebar {
    flex: 1;
    min-width: 280px;
}

.shopping-card {
    background: var(--off-white);
    padding: 25px;
    border: 1px solid #eee;
    border-top: 5px solid var(--primary-gold);
    border-radius: 8px;
}

.check-list {
    list-style: none;
    margin: 20px 0;
}

.check-list li {
    padding: 8px 0;
    border-bottom: 1px dashed #ddd;
}

.btn-shop {
    width: 100%;
    padding: 12px;
    background: var(--dark-bg);
    color: var(--white);
    border: none;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.btn-shop:hover {
    background: var(--primary-gold);
    color: var(--dark-bg);
}

/* 5. FOOTER STYLES */
.footer {
    background: var(--dark-bg);
    color: var(--white);
    padding: 50px 0 20px;
    margin-top: 60px;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
    padding: 0 20px;
}

.footer-col h3 {
    margin-bottom: 20px;
    color: var(--primary-gold);
}

.footer-col ul {
    list-style: none;
}

.footer-col ul li a {
    color: #ccc;
    text-decoration: none;
    display: block;
    margin-bottom: 10px;
}

/* 6. RESPONSIVE HAMBURGER (Mobile Only) */
@media (max-width: 768px) {
    .hamburger {
        display: block;
        cursor: pointer;
    }
    
    .hamburger span {
        display: block;
        width: 25px;
        height: 3px;
        background: var(--white);
        margin: 5px 0;
    }

    .nav-menu {
        position: fixed;
        left: -100%;
        top: 60px;
        flex-direction: column;
        background: var(--dark-bg);
        width: 100%;
        text-align: center;
        transition: 0.3s;
    }

    .nav-menu.active {
        left: 0;
    }
}
</style>
<body>

    <nav class="navbar">
        <div class="logo">MARVELLOUS<span>STORE</span></div>
        <div class="hamburger"><span></span><span></span><span></span></div>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="#shop">Shop Essentials</a></li>
            <li><a href="blogs.php">Blog</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <header class="blog-hero">
        <h1>Marvellous Living Blog</h1>
        <p>Tips, recipes, and hacks for your daily provisions.</p>
    </header>

    <main class="blog-container">
        <article class="blog-post">
            <img src="https://images.unsplash.com/photo-1542831371-29b0f74f9713?auto=format&fit=crop&q=80&w=1000" alt="Fresh Groceries" class="featured-image">
            <div class="post-meta">Published Feb 26, 2026 | 5 Min Read</div>
            <h2>5 Pantry Staples Every Kitchen Needs</h2>
            <p>Keeping a well-stocked pantry is the secret to stress-free cooking. When you have the right provisions, a "marvellous" meal is only minutes away...</p>
            
            <h3>The Essential List</h3>
            <p>Whether it's a busy Monday or a lazy Sunday, these items from our aisles are your best friends.</p>
            <ul>
                <li><strong>Premium Long Grain Rice:</strong> The base for a thousand meals.</li>
                <li><strong>Cold Pressed Vegetable Oil:</strong> For that perfect sear.</li>
                <li><strong>Marvellous Spice Blend:</strong> Our secret weapon for flavor.</li>
            </ul>
        </article>

        <aside class="sidebar">
            <div class="shopping-card">
                <h3>Get The Essentials</h3>
                <p>Pick these up at Marvellous Store today:</p>
                <ul class="check-list">
                    <li><input type="checkbox"> Basmati Rice (2kg)</li>
                    <li><input type="checkbox"> Sunflower Oil (1L)</li>
                    <li><input type="checkbox"> Sea Salt Grinder</li>
                    <li><input type="checkbox"> Tomato Puree</li>
                </ul>
                <button class="btn-shop">View Sale Items</button>
            </div>
        </aside>
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-col">
                <h2 class="footer-logo">MARVELLOUS<span>STORE</span></h2>
                <p>Your neighborhood's favorite provision store.</p>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Join Our Newsletter</h3>
                <form class="newsletter-form">
                    <input type="email" placeholder="Enter Email">
                    <button type="submit">Join</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Marvellous Store. All rights reserved.</p>
        </div>
    </footer>

    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.min.js"></script> -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Hamburger Toggle
            $('.hamburger').on('click', function() {
                $('.nav-menu').toggleClass('active');
            });

            // Close menu on link click
            $('.nav-menu a').on('click', function() {
                $('.nav-menu').removeClass('active');
            });
        });
    </script>
</body>
</html>