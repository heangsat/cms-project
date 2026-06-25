<?php 
include('db_config.php'); 
include('header.php'); 

$message = "";
$message_type = "";
$editing = false;
$edit_id = null;
$edit_title = "";
$edit_content = "";
$edit_category = "";
$edit_image = "";

// Handle Create
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $category = $_POST['category'];
    $image_url = "";

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $target_dir = "uploads/";
        $file_ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($file_ext, $allowed)) {
            $new_filename = uniqid('img_') . '.' . $file_ext;
            $target_file = $target_dir . $new_filename;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
                $image_url = $target_file;
            }
        }
    } elseif (!empty($_POST['image_url'])) {
        $image_url = $conn->real_escape_string($_POST['image_url']);
    }

    $sql = "INSERT INTO posts (title, content, image_url, category) VALUES ('$title', '$content', '$image_url', '$category')";

    if ($conn->query($sql) === TRUE) {
        $message = "New post published successfully!";
        $message_type = "success";
    } else {
        $message = "Error: " . $conn->error;
        $message_type = "danger";
    }
}

// Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $category = $_POST['category'];
    $image_url = $conn->real_escape_string($_POST['existing_image']);

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $target_dir = "uploads/";
        $file_ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($file_ext, $allowed)) {
            $new_filename = uniqid('img_') . '.' . $file_ext;
            $target_file = $target_dir . $new_filename;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
                $image_url = $target_file;
            }
        }
    } elseif (!empty($_POST['image_url'])) {
        $image_url = $conn->real_escape_string($_POST['image_url']);
    }

    $sql = "UPDATE posts SET title='$title', content='$content', image_url='$image_url', category='$category' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        $message = "Post updated successfully!";
        $message_type = "success";
    } else {
        $message = "Error: " . $conn->error;
        $message_type = "danger";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $img_sql = "SELECT image_url FROM posts WHERE id=$id";
    $img_result = $conn->query($img_sql);
    if ($img_result->num_rows > 0) {
        $img_row = $img_result->fetch_assoc();
        if (!empty($img_row['image_url']) && file_exists($img_row['image_url'])) {
            unlink($img_row['image_url']);
        }
    }
    $sql = "DELETE FROM posts WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        $message = "Post deleted successfully!";
        $message_type = "warning";
    } else {
        $message = "Error: " . $conn->error;
        $message_type = "danger";
    }
}

// Handle Bulk Delete
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['bulk_delete'])) {
    if (!empty($_POST['post_ids'])) {
        $ids = array_map('intval', $_POST['post_ids']);
        foreach ($ids as $delete_id) {
            $img_sql = "SELECT image_url FROM posts WHERE id=$delete_id";
            $img_result = $conn->query($img_sql);
            if ($img_result->num_rows > 0) {
                $img_row = $img_result->fetch_assoc();
                if (!empty($img_row['image_url']) && file_exists($img_row['image_url'])) {
                    unlink($img_row['image_url']);
                }
            }
        }
        $ids_str = implode(',', $ids);
        $sql = "DELETE FROM posts WHERE id IN ($ids_str)";
        if ($conn->query($sql) === TRUE) {
            $message = "Selected posts deleted successfully!";
            $message_type = "warning";
        } else {
            $message = "Error: " . $conn->error;
            $message_type = "danger";
        }
    }
}

// Handle Edit Request
if (isset($_GET['edit'])) {
    $editing = true;
    $edit_id = intval($_GET['edit']);
    $sql = "SELECT * FROM posts WHERE id=$edit_id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $edit_title = $row['title'];
        $edit_content = $row['content'];
        $edit_category = $row['category'];
        $edit_image = $row['image_url'];
    }
}

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 8;
$offset = ($page - 1) * $limit;

$count_sql = "SELECT COUNT(*) as total FROM posts";
$count_result = $conn->query($count_sql);
$total_posts = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_posts / $limit);

// Search & filter via GET (server-side)
$search_term = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$cat_filter = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';

$where_clause = "";
$params = [];
if (!empty($search_term)) {
    $where_clause = " WHERE (title LIKE '%$search_term%' OR content LIKE '%$search_term%')";
}
if (!empty($cat_filter)) {
    $where_clause = empty($where_clause) ? " WHERE category='$cat_filter'" : $where_clause . " AND category='$cat_filter'";
}

$sql_all = "SELECT * FROM posts" . $where_clause . " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$result_all = $conn->query($sql_all);
$all_posts = [];
if ($result_all->num_rows > 0) {
    while($row = $result_all->fetch_assoc()) {
        $all_posts[] = $row;
    }
}

// Get filtered count for pagination
$count_filtered_sql = "SELECT COUNT(*) as total FROM posts" . $where_clause;
$count_filtered_result = $conn->query($count_filtered_sql);
$total_filtered = $count_filtered_result->fetch_assoc()['total'];
$total_pages = ceil($total_filtered / $limit);

// Get stats
$total_posts_stats = $conn->query("SELECT COUNT(*) as total FROM posts")->fetch_assoc()['total'];
$sport_count = $conn->query("SELECT COUNT(*) as total FROM posts WHERE category='sport'")->fetch_assoc()['total'];
$ent_count = $conn->query("SELECT COUNT(*) as total FROM posts WHERE category='entertainment'")->fetch_assoc()['total'];

// Determine page title based on state
$page_title = "Dashboard";
$page_subtitle = "Overview of your content";
if ($editing) {
    $page_title = "Edit Post";
    $page_subtitle = "Update an existing article";
}
?>
<style>
body { background: #f5f6fa; }
.container.mt-4 { max-width: 100% !important; padding: 0 !important; margin-top: 0 !important; }

/* Toast */
.toast-container { position: fixed; top: 70px; right: 20px; z-index: 9999; }
.admin-toast {
    min-width: 350px; background: white; border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15); border-left: 4px solid;
    padding: 16px 20px; display: flex; align-items: center; gap: 12px;
    margin-bottom: 10px;
}
.admin-toast .toast-text { flex: 1; font-size: 0.9rem; color: #333; font-weight: 500; }
.admin-toast .toast-close {
    background: none; border: none; color: #999; cursor: pointer; font-size: 1.2rem; padding: 0; line-height: 1;
}
.admin-toast .toast-close:hover { color: #333; }

/* Editor toolbar */
.editor-toolbar {
    background: #f8f9fa; border: 1px solid #dee2e6; border-bottom: none;
    border-radius: 8px 8px 0 0; padding: 6px 8px; display: flex; flex-wrap: wrap; gap: 4px;
}
.editor-toolbar .toolbar-btn {
    background: none; border: 1px solid transparent; border-radius: 4px;
    padding: 4px 8px; cursor: pointer; color: #555; font-size: 0.85rem; transition: all 0.2s;
}
.editor-toolbar .toolbar-btn:hover { background: #e9ecef; border-color: #ced4da; color: #000; }
.editor-toolbar .toolbar-separator { width: 1px; background: #dee2e6; margin: 4px 4px; }

.char-counter { font-size: 0.8rem; color: #999; text-align: right; margin-top: 4px; }

/* Image upload */
.image-upload-area {
    border: 2px dashed #ddd; border-radius: 10px; padding: 20px; text-align: center;
    cursor: pointer; transition: all 0.3s ease; background: #fafafa; position: relative;
}
.image-upload-area:hover { border-color: #0d6efd; background: #f0f4ff; }
.image-upload-area.has-image { border-color: #198754; background: #f0fff4; }
.image-upload-area input[type="file"] {
    position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;
}
.image-preview { max-width: 100%; max-height: 150px; border-radius: 8px; margin-top: 10px; display: none; object-fit: cover; }
.image-preview.show { display: block; }
.image-toggle-btn { font-size: 0.8rem; color: #0d6efd; cursor: pointer; background: none; border: none; padding: 0; margin-top: 6px; }
.image-toggle-btn:hover { text-decoration: underline; }

.content-preview { max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #666; font-size: 0.85rem; }
.table-img-preview { width: 48px; height: 32px; border-radius: 4px; object-fit: cover; background: #f0f0f0; }

.category-badge { padding: 4px 12px; border-radius: 50px; font-size: 0.78rem; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
.category-badge.sport { background: #e7f1ff; color: #0d6efd; }
.category-badge.entertainment { background: #fce4ec; color: #dc3545; }

/* Sidebar */
.offcanvas-start { width: 270px !important; }
@media (min-width: 992px) {
    .offcanvas-start {
        position: fixed !important; top: 56px !important; bottom: 0 !important;
        transform: none !important; visibility: visible !important;
        background: #1a1a2e !important;
    }
    .offcanvas-backdrop { display: none !important; }
    .admin-main { margin-left: 270px; }
}
.nav-pills .nav-link {
    color: rgba(255,255,255,0.7); padding: 10px 16px; border-radius: 8px; margin: 2px 8px; font-size: 0.9rem; transition: all 0.2s;
}
.nav-pills .nav-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
.nav-pills .nav-link.active { background: rgba(13,110,253,0.25) !important; color: #6ea8fe !important; font-weight: 600; }

/* Stat cards */
.stat-card { transition: transform 0.2s; cursor: default; border: none; }
.stat-card:hover { transform: translateY(-2px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.08) !important; }
</style>

<!-- Toast message via PHP -->
<?php if ($message): ?>
<div class="toast-container">
    <div class="admin-toast border-start border-<?php echo $message_type; ?>">
        <span class="toast-text">
            <i class="bi bi-<?php echo $message_type == 'success' ? 'check-circle-fill text-success' : ($message_type == 'warning' ? 'exclamation-triangle-fill text-warning' : 'exclamation-circle-fill text-danger'); ?> me-2"></i>
            <?php echo htmlspecialchars($message); ?>
        </span>
        <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
    </div>
</div>
<?php endif; ?>

<div class="d-flex">
    <!-- ========== SIDEBAR ========== -->
    <div class="offcanvas offcanvas-start text-white border-0" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="adminSidebar" style="background: #1a1a2e;">
        <div class="offcanvas-header border-bottom border-white border-opacity-10" style="padding: 20px 20px 16px;">
            <div>
                <h5 class="offcanvas-title fw-bold text-white">
                    <i class="bi bi-gear me-2 text-warning"></i>Admin Panel
                </h5>
                <small class="text-white-50">Content Management System</small>
            </div>
            <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0 d-flex flex-column">
            <nav class="nav flex-column nav-pills mt-2">
                <div class="text-white-50 small text-uppercase fw-semibold px-3 py-2 mt-2" style="font-size: 0.7rem; letter-spacing: 1.2px;">Main Menu</div>
                <a class="nav-link <?php echo (!$editing && empty($search_term) && empty($cat_filter)) ? 'active' : ''; ?>" href="admin.php">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    <span class="badge bg-primary bg-opacity-25 text-white rounded-pill ms-auto"><?php echo $total_posts_stats; ?></span>
                </a>
                <a class="nav-link <?php echo $editing ? 'active' : ''; ?>" href="admin.php?action=new" id="newPostLink">
                    <i class="bi bi-plus-circle me-2"></i>New Post
                </a>
                <a class="nav-link <?php echo (!empty($search_term) || !empty($cat_filter)) ? 'active' : ''; ?>" href="admin.php?action=posts">
                    <i class="bi bi-list-ul me-2"></i>All Posts
                </a>

                <div class="text-white-50 small text-uppercase fw-semibold px-3 py-2 mt-3" style="font-size: 0.7rem; letter-spacing: 1.2px;">Categories</div>
                <a class="nav-link" href="sport.php">
                    <i class="bi bi-trophy me-2 text-warning"></i>Sport
                    <span class="badge bg-light bg-opacity-10 text-white-50 rounded-pill ms-auto"><?php echo $sport_count; ?></span>
                </a>
                <a class="nav-link" href="entertainment.php">
                    <i class="bi bi-film me-2 text-danger"></i>Entertainment
                    <span class="badge bg-light bg-opacity-10 text-white-50 rounded-pill ms-auto"><?php echo $ent_count; ?></span>
                </a>

                <div class="text-white-50 small text-uppercase fw-semibold px-3 py-2 mt-3" style="font-size: 0.7rem; letter-spacing: 1.2px;">Site</div>
                <a class="nav-link" href="home.php" target="_blank">
                    <i class="bi bi-eye me-2"></i>View Site
                </a>
            </nav>
            <div class="mt-auto p-3 border-top border-white border-opacity-10">
                <a href="home.php" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-arrow-left me-1"></i>Back to Homepage
                </a>
            </div>
        </div>
    </div>

    <!-- ========== MAIN CONTENT ========== -->
    <div class="admin-main w-100" style="min-height: calc(100vh - 56px); padding: 24px 30px 30px;">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <h2 class="fw-bold mb-0" style="font-size: 1.5rem; color: #1a1a2e;"><?php echo $page_title; ?></h2>
                        <p class="text-muted small mb-0"><?php echo $page_subtitle; ?></p>
                    </div>
                </div>
            </div>
            <a href="admin.php?action=new" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>New Post
            </a>
        </div>

        <!-- Stats Cards Row -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 p-3" style="background: #e8f0fe; color: #0d6efd;">
                            <i class="bi bi-file-earmark-text fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Total Posts</div>
                            <div class="fs-3 fw-bold" style="color: #1a1a2e;"><?php echo $total_posts_stats; ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 p-3" style="background: #e6f7ec; color: #198754;">
                            <i class="bi bi-trophy fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Sport</div>
                            <div class="fs-3 fw-bold" style="color: #1a1a2e;"><?php echo $sport_count; ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 p-3" style="background: #fde8ea; color: #dc3545;">
                            <i class="bi bi-film fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Entertainment</div>
                            <div class="fs-3 fw-bold" style="color: #1a1a2e;"><?php echo $ent_count; ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 p-3" style="background: #fff3e0; color: #f39c12;">
                            <i class="bi bi-activity fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Categories</div>
                            <div class="fs-3 fw-bold" style="color: #1a1a2e;">2</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Row: Form + Table -->
        <div class="row g-4">
            <!-- Left Column: Create/Edit Form -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow-sm border-0" id="postFormSection">
                    <div class="card-header py-3 fw-semibold d-flex align-items-center gap-2 <?php echo $editing ? 'bg-warning text-dark' : 'text-primary'; ?>" style="background: <?php echo $editing ? '#fff8e1' : '#e8f0fe'; ?>;">
                        <i class="bi bi-<?php echo $editing ? 'pencil-square' : 'plus-circle'; ?>"></i>
                        <?php echo $editing ? 'Edit Post' : 'Create New Post'; ?>
                    </div>
                    <div class="card-body">
                        <form action="admin.php<?php echo $editing ? '' : '?action=new'; ?>" method="POST" enctype="multipart/form-data" id="postForm">
                            <?php if ($editing): ?>
                                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                                <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_image); ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Post Title</label>
                                <input type="text" name="title" class="form-control" required placeholder="Enter news title" value="<?php echo htmlspecialchars($edit_title); ?>" maxlength="200">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Category</label>
                                <select name="category" class="form-select">
                                    <option value="sport" <?php echo $edit_category == 'sport' ? 'selected' : ''; ?>>🏆 Sport</option>
                                    <option value="entertainment" <?php echo $edit_category == 'entertainment' ? 'selected' : ''; ?>>🎬 Entertainment</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Featured Image</label>
                                <div class="image-upload-area" id="imageUploadArea">
                                    <div class="text-center">
                                        <i class="bi bi-cloud-upload fs-1 text-secondary"></i>
                                        <div class="text-muted small mt-1"><strong>Click to upload</strong><br><small>JPG, PNG, GIF, WebP (Max 5MB)</small></div>
                                    </div>
                                    <input type="file" name="image_file" id="imageFile" accept="image/jpeg,image/png,image/gif,image/webp">
                                </div>
                                <div class="mt-2">
                                    <button type="button" class="image-toggle-btn" id="toggleUrlBtn">
                                        <i class="bi bi-link-45deg me-1"></i>Or use an image URL instead
                                    </button>
                                </div>
                                <div id="imageUrlField" style="display:none;">
                                    <div class="input-group mt-2">
                                        <input type="url" name="image_url" class="form-control" placeholder="https://example.com/image.jpg" id="imageUrl">
                                        <button class="btn btn-outline-secondary" type="button" id="previewUrlBtn"><i class="bi bi-eye"></i></button>
                                    </div>
                                    <small class="text-muted">Paste a direct image URL</small>
                                </div>
                                <?php if ($editing && !empty($edit_image)): ?>
                                <div class="mt-2 d-flex align-items-center gap-2 p-2 bg-light rounded">
                                    <img src="<?php echo htmlspecialchars($edit_image); ?>" style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                                    <span class="small text-muted flex-grow-1">Current image</span>
                                    <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_image); ?>">
                                </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Content</label>
                                <div class="editor-toolbar">
                                    <button type="button" class="toolbar-btn" data-cmd="bold" title="Bold"><i class="bi bi-type-bold"></i></button>
                                    <button type="button" class="toolbar-btn" data-cmd="italic" title="Italic"><i class="bi bi-type-italic"></i></button>
                                    <button type="button" class="toolbar-btn" data-cmd="underline" title="Underline"><i class="bi bi-type-underline"></i></button>
                                    <span class="toolbar-separator"></span>
                                    <button type="button" class="toolbar-btn" data-cmd="insertUnorderedList" title="Bullet List"><i class="bi bi-list-ul"></i></button>
                                    <button type="button" class="toolbar-btn" data-cmd="insertOrderedList" title="Numbered List"><i class="bi bi-list-ol"></i></button>
                                    <span class="toolbar-separator"></span>
                                    <button type="button" class="toolbar-btn" data-cmd="formatBlock" title="Heading"><i class="bi bi-heading"></i></button>
                                </div>
                                <textarea name="content" class="form-control" rows="8" required placeholder="Write your news article here..." id="postContent"><?php echo htmlspecialchars($edit_content); ?></textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <?php if ($editing): ?>
                                    <button type="submit" name="update" class="btn btn-warning">
                                        <i class="bi bi-check-lg me-2"></i>Update Post
                                    </button>
                                    <a href="admin.php" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-lg me-1"></i>Cancel
                                    </a>
                                <?php else: ?>
                                    <button type="submit" name="create" class="btn btn-primary">
                                        <i class="bi bi-send me-2"></i>Publish Post
                                    </button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mt-3">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3"><i class="bi bi-lightbulb text-warning me-2"></i>Quick Tips</h6>
                        <ul class="small text-muted mb-0 ps-3">
                            <li class="mb-2">Use descriptive titles for better SEO</li>
                            <li class="mb-2">Upload custom images or use image URLs</li>
                            <li class="mb-2">Recommended image size: 1200x630px</li>
                            <li class="mb-2">Keep articles between 300-800 words</li>
                            <li>Preview before publishing</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right Column: Posts Table -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h5 class="fw-semibold mb-0">
                                <i class="bi bi-list-ul text-primary me-2"></i>All Posts
                            </h5>
                            <form class="d-flex gap-2" method="GET" action="admin.php">
                                <div class="input-group input-group-sm" style="width: 200px;">
                                    <input type="text" class="form-control" name="search" placeholder="Search posts..." value="<?php echo htmlspecialchars($search_term); ?>">
                                    <?php if (!empty($search_term) || !empty($cat_filter)): ?>
                                    <a href="admin.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                                    <?php endif; ?>
                                    <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
                                </div>
                                <select name="category" class="form-select form-select-sm" style="width: 140px;" onchange="this.form.submit()">
                                    <option value="">All Categories</option>
                                    <option value="sport" <?php echo $cat_filter == 'sport' ? 'selected' : ''; ?>>🏆 Sport</option>
                                    <option value="entertainment" <?php echo $cat_filter == 'entertainment' ? 'selected' : ''; ?>>🎬 Entertainment</option>
                                </select>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Bulk Delete Form -->
                    <form method="POST" id="bulkDeleteForm">
                        <div class="card-body p-0">
                            <?php if (!empty($all_posts)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0" id="postsTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col" style="width: 40px;" class="ps-4">
                                                    <input type="checkbox" class="form-check-input" id="selectAll">
                                                </th>
                                                <th scope="col" style="width: 50px;">Image</th>
                                                <th scope="col">Title</th>
                                                <th scope="col">Category</th>
                                                <th scope="col">Date</th>
                                                <th scope="col" class="text-end pe-4">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="postsTableBody">
                                            <?php foreach($all_posts as $post): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <input type="checkbox" class="form-check-input post-checkbox" name="post_ids[]" value="<?php echo $post['id']; ?>" form="bulkDeleteForm">
                                                </td>
                                                <td>
                                                    <?php if (!empty($post['image_url'])): ?>
                                                        <img src="<?php echo htmlspecialchars($post['image_url']); ?>" class="table-img-preview" alt="Thumb">
                                                    <?php else: ?>
                                                        <div class="table-img-preview d-flex align-items-center justify-content-center bg-light text-muted" style="font-size: 0.7rem;">
                                                            <i class="bi bi-image"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($post['title']); ?></div>
                                                    <div class="content-preview"><?php echo substr(strip_tags($post['content']), 0, 80); ?>...</div>
                                                </td>
                                                <td>
                                                    <span class="category-badge <?php echo $post['category']; ?>">
                                                        <?php echo $post['category'] == 'sport' ? '🏆 Sport' : '🎬 Entertainment'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <i class="bi bi-calendar3 me-1"></i><?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                                                        <br><i class="bi bi-clock me-1"></i><?php echo date('h:i A', strtotime($post['created_at'])); ?>
                                                    </small>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <div class="d-flex justify-content-end gap-1">
                                                        <a href="?edit=<?php echo $post['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <a href="?delete=<?php echo $post['id']; ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Delete this post permanently?')">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination & Bulk Delete -->
                                <div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="submit" name="bulk_delete" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete selected posts permanently?')">
                                            <i class="bi bi-trash me-1"></i>Delete Selected
                                        </button>
                                    </div>
                                    <?php if ($total_pages > 1): ?>
                                    <nav>
                                        <ul class="pagination pagination-sm mb-0">
                                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($search_term) ? '&search='.urlencode($search_term) : ''; ?><?php echo !empty($cat_filter) ? '&category='.$cat_filter : ''; ?>">
                                                    <i class="bi bi-chevron-left"></i>
                                                </a>
                                            </li>
                                            <?php 
                                            $start_page = max(1, $page - 2);
                                            $end_page = min($total_pages, $page + 2);
                                            for ($i = $start_page; $i <= $end_page; $i++): 
                                                $page_url = "?page=$i";
                                                if (!empty($search_term)) $page_url .= "&search=" . urlencode($search_term);
                                                if (!empty($cat_filter)) $page_url .= "&category=$cat_filter";
                                            ?>
                                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                                    <a class="page-link" href="<?php echo $page_url; ?>"><?php echo $i; ?></a>
                                                </li>
                                            <?php endfor; ?>
                                            <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($search_term) ? '&search='.urlencode($search_term) : ''; ?><?php echo !empty($cat_filter) ? '&category='.$cat_filter : ''; ?>">
                                                    <i class="bi bi-chevron-right"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="bi bi-inbox fs-1 text-secondary opacity-50"></i>
                                    </div>
                                    <h5 class="text-muted mb-2">No Posts Yet</h5>
                                    <p class="text-muted mb-3">
                                        <?php if (!empty($search_term) || !empty($cat_filter)): ?>
                                            No posts match your search criteria.
                                        <?php else: ?>
                                            Create your first post using the form on the left.
                                        <?php endif; ?>
                                    </p>
                                    <?php if (!empty($search_term) || !empty($cat_filter)): ?>
                                        <a href="admin.php" class="btn btn-outline-secondary">Clear Filters</a>
                                    <?php else: ?>
                                        <a href="admin.php?action=new" class="btn btn-primary">
                                            <i class="bi bi-plus-circle me-2"></i>Create Your First Post
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Minimal JS - only for rich text toolbar and image upload toggles
document.addEventListener('DOMContentLoaded', function() {
    // Rich Text Toolbar
    const contentInput = document.getElementById('postContent');
    document.querySelectorAll('.toolbar-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!contentInput) return;
            const cmd = this.dataset.cmd;
            contentInput.focus();
            const start = contentInput.selectionStart;
            const end = contentInput.selectionEnd;
            const txt = contentInput.value.substring(start, end) || 'text';
            const before = contentInput.value.substring(0, start);
            const after = contentInput.value.substring(end);
            let insert = '';
            switch(cmd) {
                case 'bold': insert = '**' + txt + '**'; break;
                case 'italic': insert = '*' + txt + '*'; break;
                case 'underline': insert = '<u>' + txt + '</u>'; break;
                case 'insertUnorderedList': insert = '\n- ' + txt; break;
                case 'insertOrderedList': insert = '\n1. ' + txt; break;
                case 'formatBlock': insert = '\n### ' + txt + '\n'; break;
                default: return;
            }
            contentInput.value = before + insert + after;
            contentInput.dispatchEvent(new Event('input'));
        });
    });

    // Image URL toggle
    const toggleUrlBtn = document.getElementById('toggleUrlBtn');
    const imageUrlField = document.getElementById('imageUrlField');
    const imageFile = document.getElementById('imageFile');
    let urlMode = false;
    if (toggleUrlBtn) {
        toggleUrlBtn.addEventListener('click', function() {
            urlMode = !urlMode;
            imageUrlField.style.display = urlMode ? 'block' : 'none';
            this.innerHTML = urlMode 
                ? '<i class="bi bi-upload me-1"></i>Or upload a file instead'
                : '<i class="bi bi-link-45deg me-1"></i>Or use an image URL instead';
            if (imageFile) imageFile.disabled = urlMode;
        });
    }

    // Preview URL image
    document.getElementById('previewUrlBtn')?.addEventListener('click', function() {
        const url = document.getElementById('imageUrl').value.trim();
        if (url) window.open(url, '_blank');
    });
});
</script>

<?php include('footer.php'); ?>