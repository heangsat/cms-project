<?php 
include('db_config.php'); 
include('header.php'); 

// Fetch recent posts from both categories
$sql_recent = "SELECT * FROM posts ORDER BY created_at DESC LIMIT 9";
$result_recent = $conn->query($sql_recent);
$recent_posts = [];
if ($result_recent->num_rows > 0) {
    while($row = $result_recent->fetch_assoc()) {
        $recent_posts[] = $row;
    }
}

// Fetch featured sport post
$sql_featured_sport = "SELECT * FROM posts WHERE category = 'sport' ORDER BY created_at DESC LIMIT 1";
$result_featured_sport = $conn->query($sql_featured_sport);
$featured_sport = $result_featured_sport->fetch_assoc();

// Fetch featured entertainment post
$sql_featured_ent = "SELECT * FROM posts WHERE category = 'entertainment' ORDER BY created_at DESC LIMIT 1";
$result_featured_ent = $conn->query($sql_featured_ent);
$featured_ent = $result_featured_ent->fetch_assoc();

// Get all categories for filter
$sql_categories = "SELECT DISTINCT category FROM posts";
$result_categories = $conn->query($sql_categories);
$categories = [];
if ($result_categories->num_rows > 0) {
    while($row = $result_categories->fetch_assoc()) {
        $categories[] = $row['category'];
    }
}
?>

<!-- Hero Section -->
<div class="p-5 mb-4 bg-dark text-white rounded-3 shadow-lg" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;">
    <div class="container-fluid py-5 text-center">
        <h1 class="display-5 fw-bold text-uppercase tracking-wide">Global News Portal</h1>
        <p class="fs-4">Your daily source for the latest in athletics and world-class entertainment.</p>
        <p class="text-white-50">Trusted by 10,000+ readers worldwide</p>
        <div class="mt-4">
            <a href="sport.php" class="btn btn-warning btn-lg px-4 me-md-2 fw-bold">
                <i class="bi bi-trophy me-2"></i>Read Sports
            </a>
            <a href="entertainment.php" class="btn btn-outline-light btn-lg px-4 fw-bold">
                <i class="bi bi-film me-2"></i>Watch Trends
            </a>
        </div>
    </div>
</div>

<!-- Featured Posts Section -->
<?php if ($featured_sport || $featured_ent): ?>
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-star-fill text-warning me-2"></i>Featured Stories
        </h2>
        <a href="#" class="btn btn-outline-primary btn-sm">View All</a>
    </div>
    <div class="row g-4">
        <?php if ($featured_sport): 
            $sport_img = !empty($featured_sport['image_url']) ? htmlspecialchars($featured_sport['image_url']) : 'https://images.unsplash.com/photo-1461896836934-bd45ba8fcfdb?auto=format&fit=crop&w=800&q=80';    
        ?>
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg overflow-hidden h-100">
                <div class="row g-0 h-100">
                    <div class="col-md-6">
                        <img src="<?php echo $sport_img; ?>" class="img-fluid h-100" style="object-fit: cover; min-height: 250px;" alt="Sport Featured">
                    </div>
                    <div class="col-md-6">
                        <div class="card-body d-flex flex-column h-100 p-4">
                            <span class="badge bg-primary mb-2 align-self-start">Sport</span>
                            <h4 class="fw-bold mb-3"><?php echo htmlspecialchars($featured_sport['title']); ?></h4>
                            <p class="text-muted small flex-grow-1"><?php echo substr(strip_tags($featured_sport['content']), 0, 150); ?>...</p>
                            <div class="mt-auto">
                                <small class="text-muted"><i class="bi bi-calendar me-1"></i> <?php echo date('M d, Y', strtotime($featured_sport['created_at'])); ?></small>
                                <a href="#" class="btn btn-primary btn-sm w-100 mt-2">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($featured_ent): 
            $ent_img = !empty($featured_ent['image_url']) ? htmlspecialchars($featured_ent['image_url']) : 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=800&q=80';
        ?>
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg overflow-hidden h-100">
                <div class="row g-0 h-100">
                    <div class="col-md-6">
                        <img src="<?php echo $ent_img; ?>" class="img-fluid h-100" style="object-fit: cover; min-height: 250px;" alt="Entertainment Featured">
                    </div>
                    <div class="col-md-6">
                        <div class="card-body d-flex flex-column h-100 p-4">
                            <span class="badge bg-danger mb-2 align-self-start">Entertainment</span>
                            <h4 class="fw-bold mb-3"><?php echo htmlspecialchars($featured_ent['title']); ?></h4>
                            <p class="text-muted small flex-grow-1"><?php echo substr(strip_tags($featured_ent['content']), 0, 150); ?>...</p>
                            <div class="mt-auto">
                                <small class="text-muted"><i class="bi bi-calendar me-1"></i> <?php echo date('M d, Y', strtotime($featured_ent['created_at'])); ?></small>
                                <a href="#" class="btn btn-danger btn-sm w-100 mt-2">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Features / Categories Section -->
<div class="row g-4 py-4">
    <div class="col-md-6">
        <div class="card h-100 border-0 shadow-md overflow-hidden hover-lift">
            <img src="https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Sport" style="height: 200px; object-fit: cover;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary text-white rounded-circle p-2 me-3">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <span class="badge bg-light text-primary">Dynamic</span>
                </div>
                <h3 class="fw-bold mb-2">Sport Arena</h3>
                <p class="text-muted mb-3">Stay updated with live scores, match highlights, and exclusive athlete interviews from across the globe.</p>
                <a href="sport.php" class="btn btn-primary w-100">Explore Sport <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card h-100 border-0 shadow-md overflow-hidden hover-lift">
            <img src="https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Entertainment" style="height: 200px; object-fit: cover;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-danger text-white rounded-circle p-2 me-3">
                        <i class="bi bi-film"></i>
                    </div>
                    <span class="badge bg-danger text-white">Trending</span>
                </div>
                <h3 class="fw-bold mb-2">Entertainment Hub</h3>
                <p class="text-muted mb-3">From Hollywood blockbusters to the latest music charts, find everything you need for your weekend plans.</p>
                <a href="entertainment.php" class="btn btn-danger w-100">Explore Entertainment <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Posts Grid -->
<?php if (!empty($recent_posts)): ?>
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-clock-history me-2 text-primary"></i>Recent Articles
        </h2>
        <div class="btn-group btn-group-sm" id="categoryFilters" role="group" aria-label="Category filter">
            <button class="btn btn-outline-primary active" data-filter="all">All</button>
            <button class="btn btn-outline-primary" data-filter="sport">🏆 Sport</button>
            <button class="btn btn-outline-primary" data-filter="entertainment">🎬 Entertainment</button>
        </div>
    </div>
    <div class="row g-4" id="postsGrid">
        <?php foreach($recent_posts as $index => $post): ?>
        <div class="col-md-6 col-lg-4 post-item" data-category="<?php echo $post['category']; ?>">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition fade-in-up card-img-zoom">
                <div class="position-relative overflow-hidden">
                    <?php 
                    $post_img = !empty($post['image_url']) ? htmlspecialchars($post['image_url']) : (($post['category'] == 'sport') 
                        ? 'https://images.unsplash.com/photo-1461896836934-bd45ba8fcfdb?auto=format&fit=crop&w=800&q=80'
                        : 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=800&q=80');
                    $badge_class = ($post['category'] == 'sport') ? 'bg-primary' : 'bg-danger';
                    $category_label = ucfirst($post['category']);
                    ?>
                    <img src="<?php echo $post_img; ?>" class="card-img-top" style="height: 220px; object-fit: cover;" alt="<?php echo $category_label; ?>">
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge <?php echo $badge_class; ?> px-3 py-2 shadow-sm"><?php echo $category_label; ?></span>
                    </div>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-dark mb-2"><?php echo htmlspecialchars($post['title']); ?></h5>
                    <p class="card-text text-secondary small mb-3 flex-grow-1"><?php echo substr(strip_tags($post['content']), 0, 100); ?>...</p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <small class="text-muted"><i class="bi bi-clock me-1"></i> <?php echo timeAgo($post['created_at']); ?></small>
                        <a href="#" class="btn btn-sm btn-outline-primary">Read <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Stats Section -->
<div class="bg-white p-5 rounded shadow-sm mb-5">
    <div class="row text-center g-4">
        <div class="col-md-3 col-6">
            <div class="p-3">
                <div class="bg-primary bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-file-earmark-text fs-3"></i>
                </div>
                <h2 class="fw-bold text-primary mb-1">500+</h2>
                <p class="text-muted small mb-0">Articles Published</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-3">
                <div class="bg-success bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-lightning-charge fs-3"></i>
                </div>
                <h2 class="fw-bold text-success mb-1">24/7</h2>
                <p class="text-muted small mb-0">Live Updates</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-3">
                <div class="bg-warning bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-people fs-3"></i>
                </div>
                <h2 class="fw-bold text-warning mb-1">10k+</h2>
                <p class="text-muted small mb-0">Daily Readers</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-3">
                <div class="bg-danger bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-globe fs-3"></i>
                </div>
                <h2 class="fw-bold text-danger mb-1">50+</h2>
                <p class="text-muted small mb-0">Countries Reached</p>
            </div>
        </div>
    </div>
</div>

<!-- Newsletter Section -->
<div class="bg-primary bg-gradient text-white p-5 rounded shadow mb-5">
    <div class="row align-items-center">
        <div class="col-lg-8 mb-3 mb-lg-0">
            <h3 class="fw-bold mb-2"><i class="bi bi-envelope-heart me-2"></i>Stay in the Loop</h3>
            <p class="mb-0">Get the latest news delivered directly to your inbox. No spam, just quality content.</p>
        </div>
        <div class="col-lg-4">
            <div class="input-group">
                <input type="email" class="form-control" placeholder="Enter your email" aria-label="Email">
                <button class="btn btn-warning fw-bold" type="button">Subscribe Now</button>
            </div>
        </div>
    </div>
</div>

<style>
/* Local styles (global ones in header.php) */
.hover-lift:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
}
.hover-shadow:hover {
    box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
    transform: translateY(-3px);
}
.transition {
    transition: all 0.3s ease;
}

/* Filter animation */
.post-item {
    transition: all 0.4s ease;
}
.post-item.hidden {
    display: none;
}
.post-item.showing {
    display: block;
    animation: fadeInUp 0.5s ease forwards;
}

/* Active filter indicator */
.btn-group .btn-outline-primary.active {
    background-color: #0d6efd;
    color: white;
}
</style>

<script>
// ========== Category Filter Functionality ==========
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('#categoryFilters .btn');
    const postItems = document.querySelectorAll('.post-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Update active state
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            let delay = 0;

            postItems.forEach((item, index) => {
                const category = item.dataset.category;
                const shouldShow = filter === 'all' || category === filter;

                if (shouldShow) {
                    item.classList.remove('hidden');
                    item.classList.add('showing');
                    item.style.animationDelay = `${delay}s`;
                    delay += 0.1;
                } else {
                    item.classList.add('hidden');
                    item.classList.remove('showing');
                }
            });
        });
    });
});
</script>

<?php 
// Helper function to display relative time
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    if ($time < 60) return 'Just now';
    if ($time < 3600) return floor($time/60) . ' mins ago';
    if ($time < 86400) return floor($time/3600) . ' hours ago';
    return floor($time/86400) . ' days ago';
}
?>

<?php include('footer.php'); ?>
