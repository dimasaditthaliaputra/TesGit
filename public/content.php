<!-- Hero Section -->
<section id="home" class="hero-section pt-5">
    <div class="container width-100">
        <div class="row align-items-center">
            <div class="col-12 col-xl-8 mx-auto min-vh-100 d-flex flex-column justify-content-center align-items-center text-center">
                <button class="btn btn-small1 text-light rounded-pill">Politeknik Negeri Malang</button>
                <h1 class="display-5 text-gradient p-3">Laboratorium<br>Information and Learning<br>Engineering Technology</h1>
                <p class="text-light mb-5">Pusat riset dan inovasi sistem informasi untuk mendukung kegiatan akademik dan industri. Pusat riset dan inovasi sistem informasi untuk mendukung kegiatan akademik dan industri.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <button class="btn btn-primary btn-lg me-3">Explore More
                        <i class="bi bi-arrow-right"></i>
                    </button>
                    <button class="btn btn-outline-primary btn-lg">Learn More
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Video - Positioned Absolutely -->
    <div class="col-xl-10 mx-auto" id="video-content">
        <div class="video-wrapper">
            <iframe
                src="https://www.youtube.com/embed/Fcv2-z0WXys?si=mvSvdx-QPVvv6gnk%22"
                title="Laboratory Team"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</section>

<!-- Smart Research Section -->
<section id="research" class="research-section bg-light">
    <div class="container text-center">
        <button class="btn btn-small2 text-primary rounded-pill"><i class="bi bi-box-seam-fill"></i> &nbsp;Lab Products & Equipments</button>
        <h1 style="font-size: 48px" class="fw-medium mb-2">Smart Research</h1>
        <h1 style="font-size: 48px" class="fw-medium mb-4 text-primary">Real Innovation</h1>
        <p class="text-muted mb-5">Platform dan aplikasi yang dikembangkan untuk mendukung pembelajaran<br>modern dan transformasi digital pendidikan</p>
        <div class="row g-4">
            <?php
            try {
                $sql = "(SELECT 
                    'Product' AS type, 
                    product_name AS name, 
                    description,
                    image_name,
                    product_link AS link
                FROM products
                ORDER BY release_date DESC
                LIMIT 6)
                UNION ALL
                (SELECT 
                    'Equipment' AS type, 
                    equipment_name AS name, 
                    description,
                    image_name,
                    NULL AS link
                FROM equipments
                ORDER BY manufacture_year DESC
                LIMIT 6)";
                
                $stmt = $db->prepare($sql);
                $stmt->execute();
                $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($items as $item) {
                    // Tentukan background image
                    $bg_style = "";
                    if (!empty($item['image_name'])) {
                        if ($item['type'] === 'Product') {
                            $img_url = BASE_URL . 'uploads/products/' . $item['image_name'];
                        } else {
                            $img_url = BASE_URL . 'uploads/equipments/' . $item['image_name'];
                        }
                        $bg_style = "background-image: url('$img_url');";
                    }
                    
                    // Link untuk product
                    $link = (!empty($item['link']) && $item['type'] === 'Product') ? $item['link'] : '#';
                    $is_clickable = (!empty($item['link']) && $item['type'] === 'Product');
                    
                    echo '<div class="col-lg-4 col-md-6">';
                    
                    if ($is_clickable) {
                        echo '<a href="' . $link . '" target="_blank" class="item-card ' . (!empty($item['image_name']) ? 'item-card-bg' : '') . '" style="' . $bg_style . '">';
                    } else {
                        echo '<div class="item-card ' . (!empty($item['image_name']) ? 'item-card-bg' : '') . '" style="' . $bg_style . '">';
                    }
                    
                    echo '<div class="item-content">
                            <h3 class="item-title">' . htmlspecialchars($item['name']) . '</h3>
                            <p class="item-desc">' . htmlspecialchars($item['description']) . '</p>
                          </div>';
                    
                    if ($is_clickable) {
                        echo '</a>';
                    } else {
                        echo '</div>';
                    }
                    
                    echo '</div>';
                }
                
            } catch (PDOException $e) {
                echo '<div class="col-12"><p class="text-danger">Error: ' . $e->getMessage() . '</p></div>';
            }
            ?>
        </div>
    </div>
</section>


<!-- Pilar Sections -->
<section id="pillars" class="pillars-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <button class="btn btn-small2 text-primary rounded-pill"><i class="bi bi-lightbulb-fill"></i> &nbsp;4 Main Pillars</button>
            <h1 style="font-size: 48px" class="fw-medium mb-2">Four Pillars</h1>
            <h1 style="font-size: 48px" class="fw-medium mb-4 text-primary">One Vision of Innovation</h1>
            <p class="text-muted mb-5">Platform dan aplikasi yang dikembangkan untuk mendukung pembelajaran<br>modern dan transformasi digital pendidikan</p>
        </div>
        <?php
        try {
            $sql = "SELECT id, title, description, icon_image FROM pilar ORDER BY id";
            $stmt = $db->prepare($sql);
            $stmt->execute();
            $features = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $counter = 0;
            foreach ($features as $feature) {
                $flexClass = ($counter % 2 == 1) ? 'flex-row-reverse' : '';
                
                // Path gambar icon
                $iconPath = BASE_URL . 'uploads/pilar/' . htmlspecialchars($feature['icon_image']);
                
                echo '<div class="row align-items-center mb-5 pb-3 ' . $flexClass . '">
                    <div class="col-lg-8 mb-4 mb-lg-0">
                        <div class="pillar-text-content">
                            <h2 class="pillar-title text-primary">' . htmlspecialchars($feature['title']) . '</h2>
                            <p class="pillar-description text-secondary">' . htmlspecialchars($feature['description']) . '</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="pillar-card">
                            <img src="' . $iconPath . '" alt="' . htmlspecialchars($feature['title']) . '" class="pillar-card-img">
                        </div>
                    </div>
                </div>';
                $counter++;
            }
        } catch (PDOException $e) {
            echo '<div class="alert alert-danger">Error loading features: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>
    </div>
</section>

<!-- Collaboration Section - Using foreach to fetch partners from database -->
<section class="collaboration-section py-5 bg-white">
    <div class="container text-center">
        <button class="btn btn-small2 text-primary rounded-pill"><i class="bi bi-handshake"></i>  Partnerships</button>
        <h1 style="font-size: 48px" class="fw-medium mb-2">Powered by Collaboration</h1>
        <h1 style="font-size: 48px" class="fw-medium mb-4 text-primary">Designed for Impact</h1>
        <p class="text-muted mb-5">Building partnerships with leading institutions worldwide</p>
        
        <div class="row g-4 justify-content-center">
            <?php
            try {
                $sql = "SELECT id, partner_name, partner_logo, url FROM partner ORDER BY id";
                $stmt = $db->prepare($sql);
                $stmt->execute();
                $partners = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($partners as $partner) {
                    $img_src = !empty($partner['partner_logo']) 
                        ? BASE_URL . 'uploads/partner/' . htmlspecialchars($partner['partner_logo']) 
                        : ''; 

                    $link = !empty($partner['url']) ? htmlspecialchars($partner['url']) : '#';
                    
                    echo '<div class="col-6 col-md-3 d-flex">';
                        echo '<a href="' . $link . '" target="_blank" class="collaboration-card w-100 text-decoration-none">';
                            
                            // 1. Tampilkan Logo (Jika ada)
                            echo '<div class="partner-logo-wrapper mb-3">'; // Kasih jarak bawah (mb-3)
                            if ($img_src) {
                                echo '<img src="' . $img_src . '" alt="' . htmlspecialchars($partner['partner_name']) . '" class="img-fluid partner-logo">';
                            } else {
                                echo '<span class="display-6 d-block">🏫</span>';
                            }
                            echo '</div>';

                            // 2. Tampilkan Nama (SELALU MUNCUL)
                            echo '<h6 class="partner-name">' . htmlspecialchars($partner['partner_name']) . '</h6>';

                        echo '</a>';
                    echo '</div>';
                }
            } catch (PDOException $e) {
                echo '<div class="col-12"><div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div></div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- News Section - Using foreach to fetch news from database -->
<section id="news" class="news-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <button class="btn btn-small2 text-primary rounded-pill"><i class="bi bi-newspaper"></i> &nbsp;News</button>
            <h1 style="font-size: 48px" class="fw-medium mb-2">Stay Updated</h1>
            <h1 style="font-size: 48px" class="fw-medium mb-4 text-primary">Latest News</h1>
            <p class="text-muted mb-5">Recent activities, achievements, and announcements from our research group</p>
        </div>
        <div class="row g-4">
            <?php
            try {
                $sql = "SELECT id, title, content, image_name, publish_date FROM news WHERE is_publish = TRUE ORDER BY publish_date DESC LIMIT 3";
                $stmt = $db->prepare($sql);
                $stmt->execute();
                $news = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($news as $article) {
                    $iconPath = BASE_URL . 'uploads/news/' . htmlspecialchars($article['image_name']);
                    $date = date('F d, Y', strtotime($article['publish_date']));
                    $excerpt = substr($article['content'], 0, 100) . '...';

                    echo '<div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 news-card">
                            <img src="' . $iconPath . '" alt="' . htmlspecialchars($article['image_name']) . '" class="card-img-top">
                            <div class="card-body">
                                <p class="small text-muted">' . htmlspecialchars($date) . '</p>
                                <h5 class="card-title fw-bold">' . htmlspecialchars($article['title']) . '</h5>
                                <p class="card-text text-secondary">' . htmlspecialchars($excerpt) . '</p>
                            </div>
                            <div class="card-footer bg-white border-0">
                                <a href="news-detail.php?id=' . $article['id'] . '" class="text-primary text-decoration-none">Read more →</a>
                            </div>
                        </div>
                    </div>';
                }
            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">Error loading news: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        <div class="text-center mt-5">
            <a href="news.php" class="btn btn-primary btn-lg">View All News</a>
        </div>
    </div>
</section>

<!-- Team Section - Using foreach to fetch staff from database -->
<section id="team" class="team-section py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <button class="btn btn-small2 text-primary rounded-pill"><i class="bi bi-people-fill"></i>  Meet Our Team</button>
            <h1 style="font-size: 48px" class="fw-medium mb-2">Our Team</h1>
            <h1 style="font-size: 48px" class="fw-medium mb-4 text-primary">Researchers & Educators</h1>
            <p class="text-muted mb-5">Meet the talented researchers who drive our research and innovation</p>
        </div>

        <div class="carousel-wrapper" id="carouselWrapper">
            <?php 
            if (!empty($staffs)) {
                foreach ($staffs as $staff) {
                    $img_src = !empty($staff['profile_image']) 
                        ? BASE_URL . 'uploads/staff/' . htmlspecialchars($staff['profile_image']) 
                        : 'https://ui-avatars.com/api/?name=' . urlencode($staff['name']) . '&background=random&size=200&color=fff';
                    ?>
                    
                    <div class="slider-item"> 
                        <div class="card border-0 text-center h-100 team-card mx-2">
                            
                            <div class="team-image-wrapper mx-auto mt-4">
                                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($staff['name']); ?>" class="team-image">
                            </div>

                            <div class="card-body">
                                <h5 class="card-title fw-bold mt-4 staff-name-landing">
                                    <?php echo htmlspecialchars($staff['name']); ?>
                                </h5>
                                
                                <p class="staff-role-landing fw-bold mb-2 text-muted">
                                    <?php echo htmlspecialchars($staff['position'] ?? '-'); ?>
                                </p>
                                
                                <p class="card-text small text-secondary">
                                    <?php echo htmlspecialchars(substr($staff['bio'] ?? '', 0, 100)) . '...'; ?>
                                </p>
                                
                                <div class="social-links mt-3">
                                    <a href="staff-detail.php?id=<?php echo $staff['id']; ?>" class="profile-btn">
                                        <i class="bi bi-plus-lg"></i> Show Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php 
                }
            } else {
                echo '<div class="w-100 text-center"><p class="text-muted">Belum ada data staff.</p></div>';
            }
            ?>
        </div>

        <div class="navigation-controls">
            <button class="nav-btn" id="prevBtn" onclick="previousSlide()">
                <i class="bi bi-chevron-left"></i>
            </button>
            <span class="swipe-text">Click to Swipe</span>
            <button class="nav-btn" id="nextBtn" onclick="nextSlide()">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact-section py-5 mb-5 bg-light">
    <div class="container">
        <!-- Toast Notification -->
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999;">
            <div id="copyToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive" aria-atomic="true" style="background: var(--primary-color);">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle me-2"></i>
                        <span id="toastMessage">Copied to clipboard!</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>

        <div class="row align-items-stretch">
            <div class="col-lg-7 mb-4 mb-lg-0 d-flex flex-column">
                <h1 class="contact-title-main">Reach Out to Us</h1>
                <h1 class="contact-title-accent">With Any Questions</h1>

                <form class="contact-form flex-grow-1 d-flex flex-column" method="POST" action="process-contact.php">
                    <div class="mb-3">
                        <input type="text" class="contact-input" name="name" placeholder="Full Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="contact-input" name="institution" placeholder="Institution/Organization" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="contact-input" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="mb-3">
                        <input type="tel" class="contact-input" name="phone_number" placeholder="Phone Number" required>
                    </div>
                    <div class="mb-3 flex-grow-1 d-flex flex-column">
                        <textarea class="contact-textarea flex-grow-1" name="message" placeholder="Message" style="min-height: 120px;" required></textarea>
                    </div>
                    <button type="submit" class="contact-btn-submit mt-auto">Send Message</button>
                </form>
            </div>

            <div class="col-lg-5 d-flex">
                <div class="contact-info-card w-100 d-flex flex-column">
                    <?php
                    try {
                        $sql = "SELECT lab_name, address_street, address_city, address_postal_code, phone_number, email_contact, operating_hours FROM institution_profile WHERE id_profile = 1";
                        $stmt = $db->prepare($sql);
                        $stmt->execute();
                        $institution = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($institution) {
                            echo '<div class="mb-4 pb-3" style="border-bottom: 1px solid var(--border-color2);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h5 class="contact-phone mb-0" style="font-size: 20px;">' . htmlspecialchars($institution['phone_number']) . '</h5>
                                    <button type="button" onclick="copyToClipboard(\'' . htmlspecialchars($institution['phone_number']) . '\', \'Phone number\', event)" class="btn btn-sm copy-btn" title="Copy phone number">
                                        <i class="bi bi-files me-2"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <a href="mailto:' . htmlspecialchars($institution['email_contact']) . '" class="contact-email" style="font-size: 16px;">' . htmlspecialchars($institution['email_contact']) . '</a>
                                    <button type="button" onclick="copyToClipboard(\'' . htmlspecialchars($institution['email_contact']) . '\', \'Email\', event)" class="btn btn-sm copy-btn" title="Copy email">
                                        <i class="bi bi-files me-2"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="contact-map-container" style="height: 180px;">
                                    <iframe 
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.3872!2d112.6130!3d-7.9463!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd629e6b8e6b881%3A0x8de2d7618a7b0b8!2sPoliteknik%20Negeri%20Malang%20-%20Gedung%20Teknik%20Sipil!5e0!3m2!1sen!2sid!4v1234567890"
                                        width="100%" 
                                        height="180" 
                                        style="border:0;" 
                                        allowfullscreen="" 
                                        loading="lazy">
                                    </iframe>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <p class="contact-address mb-2" style="font-size: 16px;">Indonesia, ' . htmlspecialchars($institution['address_postal_code']) . '</p>
                                <p class="contact-address mb-2" style="font-size: 16px;">' . htmlspecialchars($institution['address_city']) . '</p>
                                <p class="contact-address mb-0" style="font-size: 16px;">' . htmlspecialchars($institution['address_street']) . '</p>
                            </div>
                            
                            <div class="contact-hours-wrapper mb-4 pb-4">
                                <p class="contact-hours mb-0" style="font-size: 14px;">' . htmlspecialchars($institution['operating_hours']) . '</p>
                            </div>
                            
                            <div class="contact-footer mt-auto d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="contact-footer-text mb-2" style="font-size: 14px;">Please feel free to contact us regarding any</p>
                                    <p class="contact-footer-text mb-0" style="font-size: 14px;">questions or proposals you\'d like to discuss</p>
                                </div>
                                
                                <div class="contact-icon">
                                    <svg width="48" height="48" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M20 36C28.8366 36 36 28.8366 36 20C36 11.1634 28.8366 4 20 4C11.1634 4 4 11.1634 4 20C4 28.8366 11.1634 36 20 36Z" fill="#E8E8E8"/>
                                        <path d="M14.5 20.5C14.5 20.5 16.5 24 20 24C23.5 24 25.5 20.5 25.5 20.5M15.5 15H15.51M24.5 15H24.51M20 34C27.732 34 34 27.732 34 20C34 12.268 27.732 6 20 6C12.268 6 6 12.268 6 20C6 27.732 12.268 34 20 34Z" class="contact-icon-stroke" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>';
                        }
                    } catch (PDOException $e) {
                        echo '<div class="alert alert-danger">Error loading institution info: ' . htmlspecialchars($e->getMessage()) . '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>