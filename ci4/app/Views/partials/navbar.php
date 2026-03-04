<header>
    <a href="/" class="logo-brand">
        <img src="<?= base_url('Logo.png') ?>" alt="Pizza King Logo" class="header-logo">
        <h1>Pizza King</h1>
    </a>
    <nav>
        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="/shop">Shop</a></li>
            <li><a href="/about">About</a></li>
            <?php if (session()->get('isLoggedIn')): ?>
                <li><a href="<?= base_url('admin/pizza/store') ?>">Manage Store</a></li>
                <li><a href="<?= base_url('logout') ?>"
                        style="color: #666; background: #eee; padding: 5px 15px; border-radius: 20px;">Logout</a></li>
            <?php else: ?>
                <li><a href="<?= base_url('login') ?>" class="login-btn"
                        style="background: white; color: var(--primary-color); font-weight: bold; border-radius: 20px; padding: 5px 15px;">Login</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</header>