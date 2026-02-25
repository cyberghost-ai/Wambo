<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mercy Wambui | Contemporary Art</title>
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
                <a href="index.php" class="nav-link active">Home</a>
                <a href="gallery.php" class="nav-link">Gallery</a>
                <a href="about.php" class="nav-link">About</a>
            </div>
            <div class="nav-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Motion Typography -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-motion">
                <div class="motion-line">
                    <span class="motion-word" style="--i:1">CONTEMPORARY</span>
                    <span class="motion-word" style="--i:2">VISIONS</span>
                </div>
                <div class="motion-line">
                    <span class="motion-word" style="--i:3">BY</span>
                    <span class="motion-word hero-name" style="--i:4">MERCY WAMBUI</span>
                </div>
            </div>
            <div class="hero-scroll">
                <span>Scroll to explore</span>
                <div class="scroll-arrow">↓</div>
            </div>
        </div>
    </section>

    <!-- Puzzle Grid Section -->
    <section class="puzzle-section">
        <div class="section-header">
            <h2 class="section-title">Featured Works</h2>
            <div class="section-line"></div>
        </div>

        <div class="puzzle-grid" id="puzzleGrid">
            <?php
            $imageDir = 'images/';
            $images = glob($imageDir . '*.{jpg,jpeg,png,gif,JPG,JPEG,PNG,GIF}', GLOB_BRACE);
            
            // Limit to 12 images for home page
            $featuredImages = array_slice($images, 0, 12);
            shuffle($featuredImages);
            
            $sizes = [
                'large', 'medium', 'small', 'medium',
                'small', 'large', 'medium', 'small',
                'medium', 'small', 'large', 'medium'
            ];
            
            foreach ($featuredImages as $index => $image) {
                $size = $sizes[$index % count($sizes)];
                $imgData = @getimagesize($image);
                $width = $imgData[0] ?? 1200;
                $height = $imgData[1] ?? 800;
                
                echo '<div class="puzzle-item ' . $size . '" data-index="' . $index . '">';
                echo '<div class="puzzle-inner">';
                echo '<div class="puzzle-image-wrapper">';
                echo '<img src="' . $image . '" ';
                echo 'alt="Mercy Wambui Artwork" ';
                echo 'width="' . $width . '" ';
                echo 'height="' . $height . '" ';
                echo 'loading="lazy" ';
                echo 'class="puzzle-image">';
                echo '</div>';
                echo '<div class="puzzle-overlay">';
                echo '<span class="puzzle-number">' . str_pad($index + 1, 2, '0', STR_PAD_LEFT) . '</span>';
                echo '<span class="puzzle-view">View →</span>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>

        <div class="section-footer">
            <a href="gallery.php" class="view-all-btn">
                <span>View Full Gallery</span>
                <svg viewBox="0 0 24 24" width="20" height="20">
                    <path d="M5 12h14m-7-7l7 7-7 7" stroke="currentColor" stroke-width="2" fill="none"/>
                </svg>
            </a>
        </div>
    </section>

    <!-- Motion Statistics -->
    <section class="stats-section">
        <div class="stats-container">
            <div class="stat-item" data-count="<?php echo count($images); ?>">
                <span class="stat-number">0</span>
                <span class="stat-label">Artworks</span>
            </div>
            <div class="stat-item" data-count="2026">
                <span class="stat-number">0</span>
                <span class="stat-label">Collection</span>
            </div>
            <div class="stat-item" data-count="48">
                <span class="stat-number">0</span>
                <span class="stat-label">Moments</span>
            </div>
            <div class="stat-item" data-count="1">
                <span class="stat-number">0</span>
                <span class="stat-label">Artist</span>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-left">
                <h3>Mercy Wambui</h3>
                <p>Contemporary Visual Artist</p>
            </div>
            <div class="footer-right">
                <div class="footer-social">
                    <a href="#" class="social-link">IG</a>
                    <a href="#" class="social-link">TW</a>
                    <a href="#" class="social-link">YT</a>
                </div>
                <p class="copyright">© 2026 All rights reserved</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
