<!DOCTYPE html>
<html lang="en" style="margin: 0 !important;">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

  <?php wp_head(); ?>
</head>

<body>
  <nav class="navbar">
    <div class="nav-container">
      <a href="/" class="logo">
        <img src="https://storage.googleapis.com/msgsndr/5xhiZFWUPv9xmYTSSdXO/media/6932b045e6551c876174b88d.png"
          alt="GrowSocials.ai Logo" class="logo__icon-image" />
        <span class="logo-text">GrowReach AI</span>
      </a>
      <div class="nav-links desktop-only">
        <?php wp_nav_menu([
          'theme_location' => 'header-nav',
          'container' => false,
          'menu_class' => '',
          'fallback_cb' => false,
          'walker' => new Header_Desktop_Walker(),
          'items_wrap' => '%3$s',
        ]); ?>
      </div>
      <div class="nav-actions">
        <a href="https://dashboard.growreach.app/login" target="_blank" class="btn btn-signin">Sign In</a>
        <a href="https://dashboard.growreach.app/start" target="_blank" class="btn btn-get-started">Start 14-Day Free
          Trial</a>
        <button class="menu-toggle" aria-label="Toggle menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
    <!-- Mobile Menu -->
    <div class="mobile-menu">
      <div class="mobile-menu-content">
        <?php wp_nav_menu([
          'theme_location' => 'header-nav',
          'container' => false,
          'menu_class' => '',
          'fallback_cb' => false,
          'walker' => new Header_Mobile_Walker(),
          'items_wrap' => '%3$s',
        ]); ?>
        <div class="mobile-menu-actions">
          <a href="https://dashboard.growreach.app/login" target="_blank" class="btn btn-signin">Sign In</a>
          <a href="https://dashboard.growreach.app/start" target="_blank" class="btn btn-get-started">Start 14-Day Free
            Trial</a>
        </div>
      </div>
    </div>
  </nav>