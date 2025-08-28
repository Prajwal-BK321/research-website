<?php
// includes/header.php
require_once 'config.php';

$meta = generateMetaTags($page_title ?? '', $page_description ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $meta['description']; ?>">
    <meta name="keywords" content="AI research, machine learning, artificial intelligence, natural language processing">
    <meta name="author" content="AI Research Hub">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo $meta['title']; ?>">
    <meta property="og:description" content="<?php echo $meta['description']; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    
    <title><?php echo $meta['title']; ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation Header -->
    <header class="site-header">
        <div class="container">
            <nav class="main-navigation">
                <div class="nav-brand">
                    <a href="index.php" class="logo">
                        <i class="fas fa-brain"></i>
                        <span><?php echo SITE_TITLE; ?></span>
                    </a>
                </div>
                
                <div class="nav-menu" id="navMenu">
                    <ul class="nav-list">
                        <?php foreach ($navigation as $label => $link): ?>
                            <li class="nav-item">
                                <a href="<?php echo $link; ?>" class="nav-link">
                                    <?php echo $label; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="nav-toggle" id="navToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>