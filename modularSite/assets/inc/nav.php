
<?php
// Shared navigation for Astoria Park
$base = '/~em5694/240/queens/';
?>

<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
    <a class="brand" href="<?php echo $base; ?>" aria-label="Astoria Park home">
        <span class="brand-mark" aria-hidden="true">AP</span>
        <span class="brand-text">ASTORIA <span>PARK GUIDE</span></span>
    </a>

    <button class="menu-toggle" type="button"
        aria-expanded="false" aria-controls="site-nav">
        <span class="menu-icon" aria-hidden="true">☰</span>
        <span class="sr-only">Toggle navigation</span>
    </button>

    <nav class="site-nav" id="site-nav" aria-label="Main navigation">
        <a href="<?php echo $base; ?>" <?php if ($page == 'home') echo 'aria-current="page"'; ?>>Home</a>
        <a href="<?php echo $base; ?>history/" <?php if ($page == 'history') echo 'aria-current="page"'; ?>>History</a>
        <a href="<?php echo $base; ?>waterfront/" <?php if ($page == 'waterfront') echo 'aria-current="page"'; ?>>Waterfront</a>
        <a href="<?php echo $base; ?>recreation/" <?php if ($page == 'recreation') echo 'aria-current="page"'; ?>>Recreation</a>
        <a href="<?php echo $base; ?>visit/" <?php if ($page == 'visit') echo 'aria-current="page"'; ?>>Plan a Visit</a>
        <a href="<?php echo $base; ?>about/" <?php if ($page == 'about') echo 'aria-current="page"'; ?>>About</a>
    </nav>
</header>
