<?php 
include('db_config.php'); 
include('header.php'); 

// Fetch entertainment posts
$sql = "SELECT * FROM posts WHERE category = 'entertainment' ORDER BY created_at DESC LIMIT 9";
$result = $conn->query($sql);
$entertainment_posts = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $entertainment_posts[] = $row;
    }
}

// Helper function
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    if ($time < 60) return 'Just now';
    if ($time < 3600) return floor($time/60) . ' mins ago';
    if ($time < 86400) return floor($time/3600) . ' hours ago';
    return floor($time/86400) . ' days ago';
}
?>

<!-- Entertainment Header -->
<div class="py-5 mb-4 text-white border-bottom shadow-lg" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1499364615650-ec38552f4f34?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge rounded-pill bg-warning text-dark mb-3 px-3 py-2">
                    <i class="bi bi-fire me-1"></i>TRENDING NOW
                </span>
                <h1 class="display-4 fw-bold mb-2">Entertainment Hub</h1>
                <p class="lead mb-0">Movies, Music, Celebrity News, and Pop Culture</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-lg-end bg-transparent">
                        <li class="breadcrumb-item"><a href="home.php" class="text-warning">Home</a></li>
                        <li class="breadcrumb-item active text-warning">Entertainment</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Main Content --> 
    <div class="col-lg-8">
        <?php if (!empty($entertainment_posts)): ?>
            <!-- Featured Large Post -->
            <div class="card border-0 shadow-lg mb-5 overflow-hidden fade-in-up">
                <div class="row g-0">
                    <div class="col-md-6">
                        <?php $feat_ent_img = !empty($entertainment_posts[0]['image_url']) ? htmlspecialchars($entertainment_posts[0]['image_url']) : 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=800&q=80'; ?>
                        <img src="<?php echo $feat_ent_img; ?>" class="img-fluid h-100" style="object-fit: cover; min-height: 300px;" alt="Featured Entertainment">
                    </div>
                    <div class="col-md-6">
                        <div class="card-body d-flex flex-column h-100 p-4">
                            <span class="badge bg-danger mb-3 align-self-start">Featured</span>
                            <h3 class="fw-bold mb-3"><?php echo htmlspecialchars($entertainment_posts[0]['title']); ?></h3>
                            <p class="text-muted flex-grow-1"><?php echo substr(strip_tags($entertainment_posts[0]['content']), 0, 200); ?>...</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <small class="text-muted"><i class="bi bi-calendar me-1"></i> <?php echo date('M d, Y', strtotime($entertainment_posts[0]['created_at'])); ?></small>
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i> <?php echo timeAgo($entertainment_posts[0]['created_at']); ?></small>
                                </div>
                                <a href="#" class="btn btn-danger w-100">Read Full Story <i class="bi bi-arrow-right ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Posts Grid -->
            <div class="row g-4">
                <?php for($i = 1; $i < count($entertainment_posts); $i++): $post = $entertainment_posts[$i]; ?>
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm hover-shadow transition card-img-zoom fade-in-up">
                        <div class="position-relative overflow-hidden">
                            <?php $grid_ent_img = !empty($post['image_url']) ? htmlspecialchars($post['image_url']) : 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=600&q=80'; ?>
                            <img src="<?php echo $grid_ent_img; ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Entertainment">
                            <span class="position-absolute top-0 start-0 m-3 badge bg-danger px-3 py-2">Entertainment</span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($post['title']); ?></h5>
                            <p class="text-muted small mb-3 flex-grow-1"><?php echo substr(strip_tags($post['content']), 0, 100); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted"><i class="bi bi-clock me-1"></i> <?php echo timeAgo($post['created_at']); ?></small>
                                <a href="#" class="btn btn-sm btn-outline-danger">Read <i class="bi bi-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-film display-1 text-muted mb-3"></i>
                    <h3 class="text-muted">Lights, Camera... Nothing!</h3>
                    <p class="text-muted">No entertainment stories found. Use the Admin Dashboard to add some exciting content.</p>
                    <a href="admin.php" class="btn btn-danger mt-2">
                        <i class="bi bi-plus-circle me-2"></i>Add Entertainment Post
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar Section -->
    <div class="col-lg-4">
        <!-- Top Charts Widget -->
        <div class="card border-0 shadow-sm mb-4 fade-in-up">
            <div class="card-header bg-white border-0 fw-bold">
                <i class="bi bi-music-player me-2 text-danger"></i>Top Charts This Week
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">1</div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-bold">Midnight Dreams</h6>
                        <small class="text-muted">Aurora Skies</small>
                    </div>
                    <small class="text-muted">3:42</small>
                </div>
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">2</div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-bold">Neon Lights</h6>
                        <small class="text-muted">The Electric</small>
                    </div>
                    <small class="text-muted">4:15</small>
                </div>
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">3</div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-bold">Ocean Waves</h6>
                        <small class="text-muted">Serenity</small>
                    </div>
                    <small class="text-muted">5:01</small>
                </div>
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">4</div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-bold">Starboy Remastered</h6>
                        <small class="text-muted">The Weeknd</small>
                    </div>
                    <small class="text-muted">4:28</small>
                </div>
                <div class="d-flex align-items-center">
                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">5</div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-bold">The Cinema King</h6>
                        <small class="text-muted">Movie Review</small>
                    </div>
                    <small class="text-muted">2:45</small>
                </div>
            </div>
        </div>

        <!-- Video Trailers Widget -->
        <div class="card bg-dark text-white border-0 shadow fade-in-up">
            <div class="card-body p-4 text-center">
                <div class="bg-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-play-fill fs-3 text-white"></i>
                </div>
                <h5 class="fw-bold mb-2">Watch Trailers</h5>
                <p class="small text-white-50 mb-3">Access our premium video library for the latest movie trailers and music videos.</p>
                <button class="btn btn-warning btn-sm fw-bold w-100">
                    <i class="bi bi-play-circle me-1"></i>Go to Video Hub
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
}
.transition {
    transition: all 0.3s ease;
}
</style>

<?php include('footer.php'); ?>
