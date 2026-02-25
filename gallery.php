<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Mercy Wambui</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="preloader-text">
            <span>M</span><span>E</span><span>R</span><span>C</span><span>Y</span>
            <span>&nbsp;</span>
            <span>W</span><span>A</span><span>M</span><span>B</span><span>U</span><span>I</span>
        </div>
        <div class="preloader-bar"></div>
    </div>

    <!-- Custom Cursor -->
    <div class="custom-cursor"></div>
    <div class="custom-cursor-follower"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <span class="logo-text">MERCY</span>
                <span class="logo-dot"></span>
            </a>
            <div class="nav-menu">
                <a href="index.php" class="nav-link">Home</a>
                <a href="gallery.php" class="nav-link active">Gallery</a>
                <a href="about.php" class="nav-link">About</a>
            </div>
            <div class="nav-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Gallery Header -->
    <section class="gallery-header">
        <h1 class="gallery-title">Full Collection</h1>
        <div class="gallery-filters">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="portrait">Portraits</button>
            <button class="filter-btn" data-filter="abstract">Abstract</button>
            <button class="filter-btn" data-filter="contemporary">Contemporary</button>
        </div>
    </section>

    <!-- Masonry Gallery -->
    <section class="masonry-gallery">
        <div class="masonry-grid" id="masonryGrid">
            <?php
            $imageDir = 'images/';
            $images = glob($imageDir . '*.{jpg,jpeg,png,gif,JPG,JPEG,PNG,GIF}', GLOB_BRACE);
            
            foreach ($images as $index => $image) {
                $imgData = @getimagesize($image);
                $width = $imgData[0] ?? 1200;
                $height = $imgData[1] ?? 800;
                $ratio = $height / $width;
                
                // Determine span based on image ratio
                if ($ratio > 1.3) {
                    $span = 'tall';
                } elseif ($ratio < 0.7) {
                    $span = 'wide';
                } else {
                    $span = 'square';
                }
                
                echo '<div class="masonry-item ' . $span . '" data-category="portrait">';
                echo '<div class="masonry-inner">';
                echo '<img src="' . $image . '" ';
                echo 'alt="Gallery Image ' . ($index + 1) . '" ';
                echo 'width="' . $width . '" ';
                echo 'height="' . $height . '" ';
                echo 'loading="lazy" ';
                echo 'class="masonry-image">';
                echo '<div class="masonry-overlay">';
                echo '<span class="masonry-number">' . str_pad($index + 1, 2, '0', STR_PAD_LEFT) . '</span>';
                echo '<span class="masonry-expand">+</span>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </section>

    <!-- Lightbox -->
    <div class="lightbox">
        <div class="lightbox-close">×</div>
        <div class="lightbox-content">
            <div class="lightbox-image-wrapper">
                <img src="" alt="" class="lightbox-image">
            </div>
            <div class="lightbox-info">
                <h3 class="lightbox-title"></h3>
                <p class="lightbox-description"></p>
            </div>
        </div>
        <div class="lightbox-nav prev">←</div>
        <div class="lightbox-nav next">→</div>
    </div>

    <script src="script.js"></script>
</body>
</html>
