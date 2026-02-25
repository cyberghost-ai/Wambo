<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Mercy Wambui</title>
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
                <a href="gallery.php" class="nav-link">Gallery</a>
                <a href="about.php" class="nav-link active">About</a>
            </div>
            <div class="nav-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- About Hero -->
    <section class="about-hero">
        <div class="about-hero-content">
            <h1 class="about-title">Mercy Wambui</h1>
            <div class="about-subtitle">Contemporary Visual Artist</div>
        </div>
    </section>

    <!-- Artist Statement -->
    <section class="statement-section">
        <div class="statement-container">
            <div class="statement-image">
                <?php
                // Use the first image from the gallery as the artist photo
                $imageDir = 'images/';
                $images = glob($imageDir . '*.{jpg,jpeg,png,gif,JPG,JPEG,PNG,GIF}', GLOB_BRACE);
                $artistImage = !empty($images) ? $images[0] : 'https://via.placeholder.com/800x1000';
                ?>
                <img src="<?php echo $artistImage; ?>" alt="Mercy Wambui" class="artist-image">
                <div class="image-border"></div>
            </div>
            <div class="statement-text">
                <h2>Artist Statement</h2>
                <p>My work explores the intersection of memory, identity, and contemporary African experience. Through a lens of bold colors and abstract forms, I seek to capture moments that transcend the ordinary.</p>
                <p>Each piece in this collection represents a fragment of a larger narrative—a visual diary of emotions, encounters, and reflections. The recurring red motif symbolizes passion, struggle, and rebirth.</p>
                <p>Based in Nairobi, my practice is deeply influenced by the vibrant energy of urban life and the rich cultural heritage of my homeland.</p>
                <div class="statement-signature">— Mercy Wambui</div>
            </div>
        </div>
    </section>

    <!-- Exhibition Timeline -->
    <section class="timeline-section">
        <h2 class="timeline-title">Exhibitions</h2>
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-year">2026</div>
                <div class="timeline-content">
                    <h3>Solo Exhibition: "Red Thread"</h3>
                    <p>Circle Art Gallery, Nairobi</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-year">2025</div>
                <div class="timeline-content">
                    <h3>Group Exhibition: "East African Contemporary"</h3>
                    <p>National Museum, Nairobi</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-year">2024</div>
                <div class="timeline-content">
                    <h3>Young Artists Residency</h3>
                    <p>Kuona Trust, Nairobi</p>
                </div>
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
