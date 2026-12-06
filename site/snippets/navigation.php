<header>
    <a href="/" class="logo">
        <img class="logo-img" src="<?= url('assets/logo-light.webp') ?>" alt="OS">
    </a>
    <nav class="main">
        <a href="/">Home</a>
        <?php foreach ($site->children()->listed() as $item): ?>
        <?php echo $item->title()->link(); ?>
        <?php endforeach; ?>
    </nav>
</header>