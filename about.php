<?php 
include('db_config.php'); 
include('header.php'); 

// Fetch some stats
$sql_stats = "SELECT COUNT(*) as total_posts FROM posts";
$result_stats = $conn->query($sql_stats);
$stats = $result_stats->fetch_assoc();
?>

<!-- Page Header -->
<div class="py-5 mb-4 text-white border-bottom shadow-lg" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;">
    <div class="container py-4 text-center">
        <span class="badge rounded-pill bg-warning text-dark mb-3 px-3 py-2">
            <i class="bi bi-info-circle me-1"></i>ABOUT US
        </span>
        <h1 class="display-4 fw-bold mb-3">About Global News Portal</h1>
        <p class="lead mb-0">Empowering readers with timely, accurate, and engaging news content since 2024</p>
    </div>
</div>

<!-- Mission Section -->
<div class="py-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <div class="position-relative">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" alt="Our Team" class="img-fluid rounded shadow-lg">
                <div class="position-absolute bottom-0 start-0 translate-middle-y bg-warning text-dark p-4 rounded shadow">
                    <h3 class="fw-bold mb-0"><?php echo $stats['total_posts']; ?>+</h3>
                    <p class="small mb-0">Articles Published</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <h6 class="text-primary fw-bold text-uppercase mb-2">Our Mission</h6>
            <h2 class="fw-bold mb-4">Bridging the Gap Between Information and Accessibility</h2>
            <p class="lead text-muted">We strive to deliver high-quality news content that informs, educates, and entertains our global audience.</p>
            <p class="text-secondary">Global News Portal was built with a clear vision: to create a seamless content management experience for publishers and an immersive reading experience for audiences. Our platform combines cutting-edge technology with elegant design to bring you the latest in sports and entertainment.</p>
            
            <div class="row g-3 mt-2">
                <div class="col-sm-6">
                    <div class="d-flex align-items-start">
                        <div class="bg-primary bg-opacity-10 text-primary rounded p-2 me-3">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Lightning Fast</h6>
                            <p class="small text-muted mb-0">Optimized for speed and performance across all devices.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-start">
                        <div class="bg-success bg-opacity-10 text-success rounded p-2 me-3">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Secure & Reliable</h6>
                            <p class="small text-muted mb-0">Built with security best practices and clean architecture.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-start">
                        <div class="bg-warning bg-opacity-10 text-warning rounded p-2 me-3">
                            <i class="bi bi-phone"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Fully Responsive</h6>
                            <p class="small text-muted mb-0">Perfect viewing experience on any device.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-start">
                        <div class="bg-danger bg-opacity-10 text-danger rounded p-2 me-3">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Easy to Use</h6>
                            <p class="small text-muted mb-0">Intuitive interface for both editors and readers.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Counter Section -->
<div class="bg-primary bg-gradient text-white py-5 mb-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-file-earmark-text display-4 mb-3"></i>
                    <h2 class="fw-bold mb-1"><?php echo $stats['total_posts']; ?>+</h2>
                    <p class="mb-0 opacity-75">Total Articles</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-people display-4 mb-3"></i>
                    <h2 class="fw-bold mb-1">10k+</h2>
                    <p class="mb-0 opacity-75">Daily Readers</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-globe display-4 mb-3"></i>
                    <h2 class="fw-bold mb-1">50+</h2>
                    <p class="mb-0 opacity-75">Countries</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-journal-check display-4 mb-3"></i>
                    <h2 class="fw-bold mb-1">24/7</h2>
                    <p class="mb-0 opacity-75">Updates</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Technology Stack Section -->
<div class="py-5 mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold mb-3">Built With Modern Technology</h2>
        <p class="text-muted">Our platform leverages the latest web technologies for optimal performance</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
                <div class="bg-primary bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-filetype-php fs-2"></i>
                </div>
                <h5 class="fw-bold mb-2">PHP 8+</h5>
                <p class="text-muted small mb-0">Server-side scripting language powering our backend.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
                <div class="bg-info bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-database fs-2"></i>
                </div>
                <h5 class="fw-bold mb-2">MySQL</h5>
                <p class="text-muted small mb-0">Robust database management for content storage.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
                <div class="bg-primary bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-bootstrap fs-2"></i>
                </div>
                <h5 class="fw-bold mb-2">Bootstrap 5</h5>
                <p class="text-muted small mb-0">Modern CSS framework for responsive design.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
                <div class="bg-warning bg-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-layers fs-2"></i>
                </div>
                <h5 class="fw-bold mb-2">MVC Pattern</h5>
                <p class="text-muted small mb-0">Clean architecture following best practices.</p>
            </div>
        </div>
    </div>
</div>

<!-- Values / Vision Section -->
<div class="bg-white p-5 rounded shadow-sm mb-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Our Core Values</h2>
        <p class="text-muted">The principles that guide everything we do</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4 text-center">
            <div class="mb-3">
                <i class="bi bi-bullseye text-primary display-4"></i>
            </div>
            <h5 class="fw-bold">Accuracy</h5>
            <p class="text-muted small">We prioritize factual, well-researched content that our readers can trust.</p>
        </div>
        <div class="col-md-4 text-center">
            <div class="mb-3">
                <i class="bi bi-lightbulb text-warning display-4"></i>
            </div>
            <h5 class="fw-bold">Innovation</h5>
            <p class="text-muted small">Continuously improving our platform with the latest technologies and features.</p>
        </div>
        <div class="col-md-4 text-center">
            <div class="mb-3">
                <i class="bi bi-heart text-danger display-4"></i>
            </div>
            <h5 class="fw-bold">Community</h5>
            <p class="text-muted small">Building a vibrant community of readers, writers, and news enthusiasts.</p>
        </div>
    </div>
</div>

<style>
.hover-lift:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
}
</style>

<?php include('footer.php'); ?>
