<?php

$activePage = $activePage ?? ($_GET['page'] ?? 'dashboard');

?>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <path d="M3 9l2-6h14l2 6"/>
                <path d="M4 9v12h16V9"/>
                <path d="M3 9h18"/>
                <path d="M9 21v-7h6v7"/>
            </svg>
        </div>

        <div>
            <div class="brand-name">FADILLAH STORE</div>
            <div class="brand-subtitle">Management System</div>
        </div>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="nav-menu">

        <a href="index.php?page=dashboard"
           class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
            <span>▦</span> Dashboard
        </a>

        <a href="index.php?page=categories"
           class="<?= $activePage === 'categories' ? 'active' : '' ?>">
            <span>◇</span> Kategori
        </a>

        <a href="index.php?page=products"
           class="<?= $activePage === 'products' ? 'active' : '' ?>">
            <span>▣</span> Produk
        </a>

        <a href="index.php?page=sales"
           class="<?= $activePage === 'sales' ? 'active' : '' ?>">
            <span>🛒</span> Penjualan
        </a>

        <a href="index.php?page=stock"
           class="<?= $activePage === 'stock' ? 'active' : '' ?>">
            <span>▤</span> Stok
        </a>

        <a href="index.php?page=reports"
           class="<?= $activePage === 'reports' ? 'active' : '' ?>">
            <span>▥</span> Laporan
        </a>

        <?php if (($user['role'] ?? '') === 'admin'): ?>
            <a href="index.php?page=users"
               class="<?= $activePage === 'users' ? 'active' : '' ?>">
                <span>♙</span> Pengguna
            </a>
        <?php endif; ?>

    </nav>

    <div class="sidebar-bottom">

        <form method="POST" action="index.php?page=logout">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >

            <button type="submit" class="logout-link">
                <span>↪</span> Logout
            </button>

        </form>

    </div>

</aside>