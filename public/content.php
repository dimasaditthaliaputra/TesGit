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
<section id="pillars" class="pillars-section py-5 bg-white">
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

<!-- Work In Progress Section - Using foreach to fetch projects from database -->
<section id="work-in-progress" class="wip-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <button class="btn btn-small2 text-primary rounded-pill"><i class="bi bi-code-square"></i>  Ongoing Development</button>
            <h1 style="font-size: 48px" class="fw-medium mb-2">Work in Progress</h1>
            <h1 style="font-size: 48px" class="fw-medium mb-4 text-primary">Future Innovation</h1>
            <p class="text-muted mb-5">Proyek-proyek penelitian dan pengembangan aplikasi yang sedang berjalan di lab kami.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php
            // Flag untuk mengecek apakah ada proyek yang ditampilkan
            $has_wip_content = false;
            
            if (count($projects_wip) > 0) {
                foreach ($projects_wip as $project) {
                    
                    // --- 1. AMBIL ARTIKEL TERKAIT ---
                    $sql_articles = "SELECT title, year FROM publish_articles WHERE project_id = :project_id LIMIT 1";
                    $stmt_articles = $db->prepare($sql_articles);
                    $stmt_articles->bindParam(':project_id', $project['id']);
                    $stmt_articles->execute();
                    $articles = $stmt_articles->fetchAll(PDO::FETCH_ASSOC);

                    // --- 2. AMBIL ANGGOTA PROYEK & KONTRIBUSI ---
                    $sql_members = "SELECT lm.name FROM projects_member pm JOIN lab_member lm ON pm.lab_member_id = lm.id WHERE pm.project_id = :project_id LIMIT 1";
                    $stmt_members = $db->prepare($sql_members);
                    $stmt_members->bindParam(':project_id', $project['id']);
                    $stmt_members->execute();
                    $members = $stmt_members->fetchAll(PDO::FETCH_ASSOC);

                    $has_articles = count($articles) > 0;
                    $has_members = count($members) > 0;
                    
                    // ** KUNCI: Cek apakah proyek ini BENAR-BENAR KOSONG **
                    if (!$has_articles && !$has_members) {
                        continue; // Lewati proyek ini, tidak buat kartu (card)
                    }

                    // Jika proyek ada isinya, set flag true
                    $has_wip_content = true;

                    // Format tanggal
                    $start_year = date('Y', strtotime($project['start_date']));
                    $duration = $start_year . " - Present";
            ?>
                    <div class="col-lg-10">
                        <div class="card p-4 shadow-sm wip-card" id="project-<?php echo $project['id']; ?>">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-light text-primary fw-bold p-2"><?php echo htmlspecialchars($project['category']); ?></span>
                                <span class="small text-muted"><?php echo $duration; ?></span>
                            </div>

                            <h2 class="wip-title"><?php echo htmlspecialchars(strtoupper($project['project_title'])); ?></h2>
                            <p class="wip-description text-secondary"><?php echo htmlspecialchars($project['short_description']); ?></p>

                            <button
                                class="btn-explore mt-3 align-self-start"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#details-<?php echo $project['id']; ?>"
                                aria-expanded="false"
                                aria-controls="details-<?php echo $project['id']; ?>">
                                Show details <span class="arrow">&rarr;</span>
                            </button>

                            <div class="collapse mt-4" id="details-<?php echo $project['id']; ?>">
                                
                                <?php if ($has_articles): ?>
                                    <h6 class="fw-bold mb-3 text-primary">Published articles:</h6>
                                    <div class="table-responsive mb-4">
                                        <table class="table table-striped table-sm">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;">No</th>
                                                    <th>Title</th>
                                                    <th style="width: 80px;">Year</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Ambil Artikel Terkait Proyek (Full List)
                                                $sql_articles_full = "SELECT title, year FROM publish_articles WHERE project_id = :project_id ORDER BY year DESC, id DESC";
                                                $stmt_articles_full = $db->prepare($sql_articles_full);
                                                $stmt_articles_full->bindParam(':project_id', $project['id']);
                                                $stmt_articles_full->execute();
                                                $articles_full = $stmt_articles_full->fetchAll(PDO::FETCH_ASSOC);

                                                foreach ($articles_full as $i => $article) {
                                                    echo '<tr>
                                                            <td>' . ($i + 1) . '</td>
                                                            <td>' . htmlspecialchars($article['title']) . '</td>
                                                            <td>' . htmlspecialchars($article['year']) . '</td>
                                                          </tr>';
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>

                                <?php if ($has_members): ?>
                                    <h6 class="fw-bold mb-3 <?php echo ($has_articles) ? 'mt-4' : ''; ?> text-primary">Lab Member:</h6>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-sm">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;">No</th>
                                                    <th>Name</th>
                                                    <th>Title</th>
                                                    <th style="width: 80px;">Year</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Ambil Anggota Proyek (Full List)
                                                $sql_members_full = "SELECT lm.name, apm.title, apm.year 
                                                                    FROM projects_member pm
                                                                    JOIN lab_member lm ON pm.lab_member_id = lm.id
                                                                    LEFT JOIN article_project_member apm ON pm.project_id = apm.project_id AND pm.lab_member_id = apm.lab_member_id
                                                                    WHERE pm.project_id = :project_id
                                                                    ORDER BY lm.name ASC";
                                                $stmt_members_full = $db->prepare($sql_members_full);
                                                $stmt_members_full->bindParam(':project_id', $project['id']);
                                                $stmt_members_full->execute();
                                                $members_full = $stmt_members_full->fetchAll(PDO::FETCH_ASSOC);

                                                foreach ($members_full as $i => $member) {
                                                    echo '<tr>
                                                            <td>' . ($i + 1) . '</td>
                                                            <td>' . htmlspecialchars($member['name']) . '</td>
                                                            <td>' . htmlspecialchars($member['title'] ?? '-') . '</td>
                                                            <td>' . htmlspecialchars($member['year'] ?? '-') . '</td>
                                                          </tr>';
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
            <?php
                } // Akhir dari foreach ($projects_wip)
            } 
            
            // Tampilkan pesan jika setelah filtering tidak ada konten sama sekali
            if (!$has_wip_content):
            ?>
                <div class="col-lg-10 text-center">
                    <p class="text-muted">No projects currently listed as "Work in Progress" with available details.</p>
                </div>
            <?php endif; ?>
        </div>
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
            <a href="news.php" class="btn btn-news btn-lg">View All News</a>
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
                        <div class="card border-0 text-center h-100 team-card mx-2 d-flex flex-column">

                            <div class="team-image-wrapper mx-auto mt-4 flex-shrink-0">
                                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($staff['name']); ?>" class="team-image">
                            </div>

                            <div class="card-body d-flex flex-column h-100">

                                <h5 class="card-title fw-bold mt-4 staff-name-landing">
                                    <?php echo htmlspecialchars($staff['name']); ?>
                                </h5>

                                <p class="staff-role-landing fw-bold mb-2 text-muted">
                                    <?php echo htmlspecialchars($staff['position'] ?? '-'); ?>
                                </p>

                                <p class="card-text small text-secondary mb-3">
                                    <?php echo htmlspecialchars(substr($staff['bio'] ?? '', 0, 100)) . '...'; ?>
                                </p>

                                <div class="social-links mt-auto w-100 pt-2">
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