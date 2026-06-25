<?php 
include('db_config.php'); 
include('header.php'); 
?>

<!-- Page Header -->
<div class="py-5 mb-4 text-white border-bottom shadow-lg" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;">
    <div class="container py-4 text-center">
        <span class="badge rounded-pill bg-warning text-dark mb-3 px-3 py-2">
            <i class="bi bi-envelope me-1"></i>CONTACT US
        </span>
        <h1 class="display-4 fw-bold mb-3">Get In Touch</h1>
        <p class="lead mb-0">Have a question, suggestion, or just want to say hello? We'd love to hear from you.</p>
    </div>
</div>

<div class="py-5">
    <div class="row g-5">
        <!-- Contact Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <h3 class="fw-bold mb-4">Send Us a Message</h3>
                    <form action="#" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">First Name</label>
                                <input type="text" class="form-control form-control-lg" placeholder="John" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Last Name</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Email Address</label>
                                <input type="email" class="form-control form-control-lg" placeholder="john@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Phone Number</label>
                                <input type="tel" class="form-control form-control-lg" placeholder="+855 12 345 678">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark">Subject</label>
                                <input type="text" class="form-control form-control-lg" placeholder="How can we help you?" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark">Message</label>
                                <textarea class="form-control" rows="6" placeholder="Tell us more about your inquiry..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="bi bi-send me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contact Info Sidebar -->
        <div class="col-lg-4">
            <div class="mb-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-geo-alt-fill fs-4"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Visit Us</h5>
                        <p class="text-muted small mb-0">123 News Street<br>Phnom Penh, Cambodia 120101</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-envelope-fill fs-4"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Email Us</h5>
                        <p class="text-muted small mb-1">General Inquiries:</p>
                        <p class="small fw-bold">info@globalnews.com</p>
                        <p class="text-muted small mb-1">Support:</p>
                        <p class="small fw-bold">support@globalnews.com</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-telephone-fill fs-4"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Call Us</h5>
                        <p class="text-muted small mb-1">Monday - Friday, 9am - 6pm</p>
                        <p class="small fw-bold">+855 12 345 678</p>
                    </div>
                </div>

                <div class="card bg-dark text-white border-0 shadow">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-3">Follow Us</h5>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="text-white fs-4"><i class="bi bi-twitter"></i></a>
                            <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="text-white fs-4"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Section -->
<div class="mb-5">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15676.14841937013!2d104.8926443!3d11.5563715!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3109513dc8e7a16d%3A0x4c3f0c9f1b2c3d4e!2sPhnom%20Penh!5e0!3m2!1sen!2skh!4v1703123456789!5m2!1sen!2skh" 
                width="100%" 
                height="400" 
                style="border:0; filter: grayscale(20%);" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
