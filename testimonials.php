<?php 
include 'component/index_top.php';
include 'action/connection.php';

$approved_feedbacks = [];
$services_list = [];

if (isset($connect)) {
    $feedback_check = mysqli_query($connect, "SHOW TABLES LIKE 'feedbacks'");
    if ($feedback_check && mysqli_num_rows($feedback_check) > 0) {
        // Ensure flag column exists
        $col_check = mysqli_query($connect, "SHOW COLUMNS FROM feedbacks LIKE 'show_in_testimonials'");
        if ($col_check && mysqli_num_rows($col_check) === 0) {
            @mysqli_query($connect, "ALTER TABLE feedbacks ADD COLUMN show_in_testimonials TINYINT(1) NOT NULL DEFAULT 1");
        }

        // Build filter conditions
        $conditions = ["f.is_approved = 1", "f.show_in_testimonials = 1"];

        $rating_filter = isset($_GET['rating']) ? (int)$_GET['rating'] : 0;
        if ($rating_filter >= 1 && $rating_filter <= 5) {
            $conditions[] = "f.rating = " . $rating_filter;
        }

        $service_filter = isset($_GET['service']) ? trim($_GET['service']) : '';
        if ($service_filter !== '') {
            $safe_service = mysqli_real_escape_string($connect, $service_filter);
            $conditions[] = "f.service = '" . $safe_service . "'";
        }

        $where_sql = implode(' AND ', $conditions);

        $fb_query = "SELECT f.rating, f.comment, f.service, f.created_at, u.name, u.profile_pix
                     FROM feedbacks f
                     LEFT JOIN users u ON f.user_id = u.id
                     WHERE $where_sql
                     ORDER BY f.created_at DESC
                     LIMIT 24";
        $fb_result = mysqli_query($connect, $fb_query);
        if ($fb_result) {
            while ($row = mysqli_fetch_assoc($fb_result)) {
                $approved_feedbacks[] = $row;
            }
        }

        // Build service list for filter dropdown
        $svc_result = mysqli_query(
            $connect,
            "SELECT DISTINCT service FROM feedbacks WHERE service IS NOT NULL AND service <> '' ORDER BY service ASC"
        );
        if ($svc_result) {
            while ($row = mysqli_fetch_assoc($svc_result)) {
                $services_list[] = $row['service'];
            }
        }
    }
}
?>

<body>

    <style>
        .testimonial-meta {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            font-size: 12px;
            color: #777;
        }
        .rating-badge {
            padding: 4px 10px;
            border-radius: 999px;
            background: #fff5f8;
            color: #ff6b9d;
            font-weight: 600;
        }
        .service-pill {
            padding: 4px 10px;
            border-radius: 999px;
            background: #f0fff9;
            color: #0081C9;
            font-weight: 600;
        }
        .visit-date {
            font-size: 11px;
            color: #999;
        }
    </style>

    <!-- Header (Same as Index) -->
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">
                    <i class="fa-solid fa-tooth"></i>
                    B25 Dental Clinic
                </a>
                <div class="nav-links" id="navLinks">
                    <a href="index.php#services">Services</a>
                    <a href="index.php#about">About</a>
                    <a href="testimonials.php" class="active-link">Testimonials</a>
                    <a href="index.php#faq">FAQ</a>
                    <a href="login.php" class="btn">Book Now</a>
                </div>
                <div class="hamburger" id="hamburger">
                    <i class="fa-solid fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <main>
        
        <!-- Page Hero Section -->
        <section class="page-hero">
            <div class="container">
                <h1>What Our Patients Say</h1>
                <p>Real stories from real smiles.</p>
            </div>
        </section>

        <!-- Testimonials Grid Section -->
        <section class="testimonials-page-section">
            <div class="container">
                <div style="margin-bottom:20px; display:flex; flex-wrap:wrap; gap:10px; justify-content:space-between; align-items:center;">
                    <form method="get" style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; font-size:13px;">
                        <div>
                            <label for="rating" style="margin-right:4px; color:#555;">Rating:</label>
                            <select name="rating" id="rating" style="padding:6px 10px; border-radius:999px; border:1px solid #ddd;">
                                <option value="">All</option>
                                <?php for ($r = 5; $r >= 1; $r--): ?>
                                    <option value="<?php echo $r; ?>" <?php echo (isset($rating_filter) && $rating_filter === $r) ? 'selected' : ''; ?>>
                                        <?php echo $r; ?> stars
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <?php if (count($services_list) > 0): ?>
                            <div>
                                <label for="service" style="margin-right:4px; color:#555;">Service:</label>
                                <select name="service" id="service" style="padding:6px 10px; border-radius:999px; border:1px solid #ddd; max-width:220px;">
                                    <option value="">All</option>
                                    <?php foreach ($services_list as $svc): ?>
                                        <option value="<?php echo htmlspecialchars($svc); ?>" <?php echo (isset($service_filter) && $service_filter === $svc) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($svc); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <button type="submit" style="padding:6px 16px; border-radius:999px; border:none; background:#ff6b9d; color:#fff; font-weight:600; cursor:pointer;">
                            Filter
                        </button>
                        <?php if (!empty($_GET['rating']) || !empty($_GET['service'])): ?>
                            <a href="testimonials.php" style="font-size:12px; color:#888; text-decoration:none;">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="testimonials-grid">
                    <?php if (count($approved_feedbacks) > 0): ?>
                        <?php foreach ($approved_feedbacks as $index => $fb): ?>
                            <div class="testimonial-card reveal delay-100">
                                <div class="quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                                <div class="testimonial-meta">
                                    <span class="rating-badge">
                                        <?php echo (int)$fb['rating']; ?> / 5
                                    </span>
                                    <?php if (!empty($fb['service'])): ?>
                                        <span class="service-pill">
                                            <?php echo htmlspecialchars($fb['service']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="visit-date">
                                        <?php echo date('M d, Y', strtotime($fb['created_at'])); ?>
                                    </span>
                                </div>
                                <div class="stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= (int)$fb['rating']): ?>
                                            <i class="fa-solid fa-star"></i>
                                        <?php else: ?>
                                            <i class="fa-regular fa-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                                <p>"<?php echo htmlspecialchars($fb['comment']); ?>"</p>
                                <div class="client-info">
                                    <?php if (!empty($fb['profile_pix'])): ?>
                                        <img src="uploads/profile_pics/<?php echo htmlspecialchars($fb['profile_pix']); ?>" alt="Client">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/60" alt="Client">
                                    <?php endif; ?>
                                    <div>
                                        <h4><?php echo htmlspecialchars($fb['name'] ?? 'Patient'); ?></h4>
                                        <small><?php echo htmlspecialchars($fb['service'] ?? 'Visit'); ?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="testimonial-card reveal delay-100">
                            <div class="quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                            <div class="stars">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p>"Your feedback could be featured here! Submit a review after your visit."</p>
                            <div class="client-info">
                                <img src="https://via.placeholder.com/60" alt="Client">
                                <div>
                                    <h4>B25 Dental Clinic</h4>
                                    <small>Patient Feedback</small>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

<?php 
include 'component/index_bottom.php';
?>


    <!-- Script for Mobile Menu (Copy from Index) -->
    <script>
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('nav-active');
            const icon = hamburger.querySelector('i');
            if (navLinks.classList.contains('nav-active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-xmark');
            } else {
                icon.classList.remove('fa-xmark');
                icon.classList.add('fa-bars');
            }
        });
        
        // Scroll Animation
        const observerOptions = { threshold: 0.1 };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    </script>
</body>
</html>