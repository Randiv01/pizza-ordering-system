<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Home
<?= $this->endSection() ?>

<?= $this->section('description') ?>
Welcome to Pizza King! Delicious pizzas made fresh.
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="hero-slider">
    <div class="slides">
        <div class="slide active" style="background-image: url('<?= base_url('hero1.jpg') ?>');"></div>
        <div class="slide" style="background-image: url('<?= base_url('hero2.jpg') ?>');"></div>
        <div class="slide" style="background-image: url('<?= base_url('hero3.jpg') ?>');"></div>
    </div>
    <div class="slider-dots">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
    </div>
</div>

<section id="welcome" class="welcome-section section">
    <div class="container text-center">
        <h2 class="section-title">Welcome to Pizza King</h2>
        <p class="lead">Serving the most authentic and delicious pizzas in town for over a decade. We combine
            traditional recipes with the freshest local ingredients to bring you a taste of royalty.</p>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fa-solid fa-leaf icon"></i>
                <h3>Fresh Ingredients</h3>
                <p>We source our vegetables and meat daily from local farms to ensure maximum freshness.</p>
            </div>
            <div class="feature-card">
                <i class="fa-solid fa-motorcycle icon"></i>
                <h3>Fast Delivery</h3>
                <p>Hot and fresh pizza at your doorstep within 30 minutes, or it's on us!</p>
            </div>
            <div class="feature-card">
                <i class="fa-solid fa-gem icon"></i>
                <h3>Best Quality</h3>
                <p>Hand-tossed dough and secret homemade sauce make our pizzas legendary.</p>
            </div>
            <div class="feature-card">
                <i class="fa-solid fa-pizza-slice icon"></i>
                <h3>Delicious Pizza</h3>
                <p>Authentic flavors with a perfect cheese-to-topping ratio in every slice.</p>
            </div>
            <div class="feature-card">
                <i class="fa-solid fa-hands-holding-circle icon"></i>
                <h3>Customer Satisfaction</h3>
                <p>We care about your happiness. Every order is made with love and attention.</p>
            </div>
            <div class="feature-card">
                <i class="fa-solid fa-clock icon"></i>
                <h3>Open 24/7</h3>
                <p>Order anytime, day or night, and enjoy hot pizzas whenever you want.</p>
            </div>
        </div>
    </div>
</section>

<section id="hours" class="hours-section section">
    <div class="container">
        <div class="hours-wrapper">
            <div class="hours-info">
                <h2>Visit Our Store</h2>
                <div class="hours-list">
                    <div class="hour-item"><span>Monday - Friday:</span> <span>10:00 AM - 11:00 PM</span></div>
                    <div class="hour-item"><span>Saturday:</span> <span>09:00 AM - 12:00 AM</span></div>
                    <div class="hour-item"><span>Sunday:</span> <span>09:00 AM - 10:00 PM</span></div>
                </div>
                <p class="address">📍 123 Pizza Street, Colombo, Sri Lanka</p>
                <a href="/shop" class="btn-primary" style="display:inline-block; width: auto; margin-top: 1rem;">Order
                    Now</a>
            </div>
            <div class="hours-image"
                style="background-image: url('https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=800&q=80');">
            </div>
        </div>
    </div>
</section>

<section id="menu" class="section">
    <div class="container">
        <h2 class="section-title">Our Menu</h2>
        <div class="menu-items">
            <div class="menu-item">
                <img src="https://img.freepik.com/free-photo/pizza-pizza-filled-with-tomatoes-salami-olives_140725-1200.jpg"
                    alt="Margherita Pizza">
                <h3>Margherita Pizza</h3>
                <p>Classic tomato, mozzarella, and fresh basil.</p>
            </div>
            <div class="menu-item">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQugXpVRngY9P616NZ57jyx2kl-Xoq_DbC58A&s"
                    alt="Pepperoni Pizza">
                <h3>Pepperoni Pizza</h3>
                <p>Spicy pepperoni with mozzarella cheese.</p>
            </div>
            <div class="menu-item">
                <img src="https://i0.wp.com/olivesandlamb.com/wp-content/uploads/2024/05/Chicken-Parmesan-Pizza-10-4x5-1.jpg?resize=819%2C1024&ssl=1"
                    alt="Veggie Pizza">
                <h3>Veggie Pizza</h3>
                <p>Loaded with peppers, onions, and olives.</p>
            </div>
            <div class="menu-item">
                <img src="https://www.kingarthurbaking.com/sites/default/files/styles/featured_image/public/2020-03/hawaiian-pizza.jpg?itok=0_p_qD4V"
                    alt="Hawaiian Pizza">
                <h3>Hawaiian Pizza</h3>
                <p>Classic combination of ham, pineapple, and mozzarella.</p>
            </div>
        </div>
    </div>
</section>

<section id="about" class="section bg-light">
    <div class="container text-center">
        <h2 class="section-title">About Pizza King</h2>
        <p class="lead">Pizza King has been serving the freshest, tastiest pizzas since 2015. We use only high-quality
            ingredients and bake our pizzas to perfection. Come taste the difference!</p>
    </div>
</section>

<?= $this->endSection() ?>