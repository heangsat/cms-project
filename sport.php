<?php 
include('db_config.php'); 
include('header.php'); 

// Fetch sport posts
$sql = "SELECT * FROM posts WHERE category = 'sport' ORDER BY created_at DESC LIMIT 9";
$result = $conn->query($sql);
$sport_posts = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $sport_posts[] = $row;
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

<!-- Sport Category Header -->
<div class="py-5 mb-4 text-white border-bottom shadow-lg" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1461896836934-bd45ba8fcfdb?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge rounded-pill bg-warning text-dark mb-3 px-3 py-2">
                    <i class="bi bi-trophy me-1"></i>LATEST UPDATES
                </span>
                <h1 class="display-4 fw-bold mb-2">Sport Arena</h1>
                <p class="lead mb-0">The latest updates from the world of athletics</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-lg-end bg-transparent">
                        <li class="breadcrumb-item"><a href="home.php" class="text-warning">Home</a></li>
                        <li class="breadcrumb-item active text-warning">Sport</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Main News Column -->
    <div class="col-lg-8">
        <?php if (!empty($sport_posts)): ?>
            <!-- Featured Large Post -->
            <div class="card border-0 shadow-lg mb-5 overflow-hidden fade-in-up">
                <div class="row g-0">
                    <div class="col-md-6">
                        <?php $feat_sport_img = !empty($sport_posts[0]['image_url']) ? htmlspecialchars($sport_posts[0]['image_url']) : 'https://images.unsplash.com/photo-1461896836934-bd45ba8fcfdb?auto=format&fit=crop&w=800&q=80'; ?>
                        <img src="<?php echo $feat_sport_img; ?>" class="img-fluid h-100" style="object-fit: cover; min-height: 300px;" alt="Featured Sport">
                    </div>
                    <div class="col-md-6">
                        <div class="card-body d-flex flex-column h-100 p-4">
                            <span class="badge bg-primary mb-3 align-self-start">Featured</span>
                            <h3 class="fw-bold mb-3"><?php echo htmlspecialchars($sport_posts[0]['title']); ?></h3>
                            <p class="text-muted flex-grow-1"><?php echo substr(strip_tags($sport_posts[0]['content']), 0, 200); ?>...</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <small class="text-muted"><i class="bi bi-calendar me-1"></i> <?php echo date('M d, Y', strtotime($sport_posts[0]['created_at'])); ?></small>
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i> <?php echo timeAgo($sport_posts[0]['created_at']); ?></small>
                                </div>
                                <a href="#" class="btn btn-primary w-100">Read Full Story <i class="bi bi-arrow-right ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Posts Grid -->
            <div class="row g-4">
                <?php for($i = 1; $i < count($sport_posts); $i++): $post = $sport_posts[$i]; ?>
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm hover-shadow transition card-img-zoom fade-in-up">
                        <div class="position-relative overflow-hidden">
                            <?php $grid_sport_img = !empty($post['image_url']) ? htmlspecialchars($post['image_url']) : 'https://images.unsplash.com/photo-1461896836934-bd45ba8fcfdb?auto=format&fit=crop&w=600&q=80'; ?>
                            <img src="<?php echo $grid_sport_img; ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Sport">
                            <span class="position-absolute top-0 start-0 m-3 badge bg-primary px-3 py-2">Sport</span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($post['title']); ?></h5>
                            <p class="text-muted small mb-3 flex-grow-1"><?php echo substr(strip_tags($post['content']), 0, 100); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted"><i class="bi bi-clock me-1"></i> <?php echo timeAgo($post['created_at']); ?></small>
                                <a href="#" class="btn btn-sm btn-outline-primary">Read <i class="bi bi-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-trophy display-1 text-muted mb-3"></i>
                    <h3 class="text-muted">No Sports Action Yet!</h3>
                    <p class="text-muted">No sports articles found. Use the Admin Dashboard to add some exciting content.</p>
                    <a href="admin.php" class="btn btn-primary mt-2">
                        <i class="bi bi-plus-circle me-2"></i>Add Sport Post
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Live Scoreboard Widget -->
        <div class="card border-0 shadow-sm mb-4 fade-in-up">
            <div class="card-header bg-white border-0 fw-bold">
                <i class="bi bi-broadcast-pin me-2 text-danger"></i>Live Scoreboard
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-bold">Real Madrid vs Barcelona</h6>
                        <small class="text-muted">La Liga - 78'</small>
                    </div>
                    <span class="badge bg-dark fs-6">2 - 1</span>
                </div>
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-bold">Lakers vs Warriors</h6>
                        <small class="text-muted">NBA - Q3</small>
                    </div>
                    <span class="badge bg-danger fs-6">LIVE</span>
                </div>
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-bold">Man City vs Chelsea</h6>
                        <small class="text-muted">Premier League</small>
                    </div>
                    <span class="badge bg-secondary fs-6">FT</span>
                </div>
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-bold">Djokovic vs Nadal</h6>
                        <small class="text-muted">French Open</small>
                    </div>
                    <span class="badge bg-success fs-6">2 - 1</span>
                </div>
            </div>
        </div>

        <!-- Subscription Widget -->
        <div class="card bg-gradient text-white border-0 shadow fade-in-up" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
            <div class="card-body p-4 text-center">
                <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-bell-fill fs-3 text-white"></i>
                </div>
                <h5 class="fw-bold mb-2">Subscribe to Updates</h5>
                <p class="small text-white-75 mb-3">Get the latest sports results delivered to your inbox.</p>
                <div class="input-group mb-2">
                    <input type="email" class="form-control form-control-sm" placeholder="Email address">
                    <button class="btn btn-warning btn-sm fw-bold">Subscribe</button>
                </div>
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
