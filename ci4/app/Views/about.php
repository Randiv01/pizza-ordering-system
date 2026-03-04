<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
About
<?= $this->endSection() ?>

<?= $this->section('description') ?>
Learn about Pizza King – our story, mission, and team.
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="hero hero-about">
</div>

<section id="story" class="section">
    <div class="container">
        <h2 class="section-title">Who We Are</h2>
        <div class="story-grid">
            <div class="story-text">
                <p>Pizza King was founded in 2015 with one simple goal: to bring the most delicious, freshly made pizzas
                    to families across Sri Lanka. Starting from a small kitchen in Colombo, we've grown into a beloved
                    local brand.</p>
                <br>
                <p>Every pizza is handcrafted using premium ingredients sourced locally, baked in a stone oven, and
                    served with love. We believe great food brings people together.</p>
            </div>
            <div class="story-image">
                <img src="<?= base_url('cook.png') ?>" alt="Pizza being made">
            </div>
        </div>
    </div>
</section>

<section id="values" class="section bg-light">
    <div class="container">
        <h2 class="section-title">Our Values</h2>
        <div class="values-grid">
            <div class="value-card">
                <div class="icon">🍕</div>
                <h3>Quality</h3>
                <p>Only the finest ingredients make it into our pizzas.</p>
            </div>
            <div class="value-card">
                <div class="icon">❤️</div>
                <h3>Passion</h3>
                <p>Every pizza is made with heart and care.</p>
            </div>
            <div class="value-card">
                <div class="icon">🚀</div>
                <h3>Speed</h3>
                <p>Fast delivery without compromising on taste.</p>
            </div>
            <div class="value-card">
                <div class="icon">🌿</div>
                <h3>Freshness</h3>
                <p>Ingredients sourced fresh daily from local suppliers.</p>
            </div>
        </div>
    </div>
</section>

<section id="team" class="section">
    <div class="container">
        <h2 class="section-title">Meet the Team</h2>
        <div class="team-grid">
            <div class="team-card">
                <img src="https://www.foodserviceequipmentjournal.com/2021/10/Screenshot_20210914_103231.jpg"
                    alt="Chef Kamal">
                <div class="team-info">
                    <h3>Kamal Silva</h3>
                    <p>Head Chef</p>
                </div>
            </div>
            <div class="team-card">
                <img src="https://www.totaljobs.com/advice/wp-content/uploads/Sous-Chef-job-description_5719402.jpg"
                    alt="Nisha">
                <div class="team-info">
                    <h3>Nisha Perera</h3>
                    <p>Operations Manager</p>
                </div>
            </div>
            <div class="team-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS_GifU-KIS3PKPBQes57WXJlhlrBmz8z-xZA&s"
                    alt="Rohan">
                <div class="team-info">
                    <h3>Rohan Fernando</h3>
                    <p>Founder & CEO</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="cta-section">
    <div class="container text-center">
        <h2>Ready to Order?</h2>
        <a href="/shop" class="btn-primary" style="display:inline-block; width: auto; margin-top: 1rem;">Browse Our
            Menu</a>
    </div>
</div>
<?= $this->endSection() ?>