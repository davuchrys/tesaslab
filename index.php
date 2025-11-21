<?php
// index.php - Template-based UI that lists tpmodul entries and supports edit/delete
include "koneksi.php";

// Handle delete via POST for safety
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = mysqli_real_escape_string($kon, $_POST['delete_id']);
    $sql = "DELETE FROM tpmodul WHERE id_TP='$id'";
    mysqli_query($kon, $sql);
    header('Location: index.php');
    exit;
}

// Fetch rows
$rows = [];
$sql = "SELECT * FROM tpmodul ORDER BY id_TP DESC";
$res = mysqli_query($kon, $sql);
while ($r = mysqli_fetch_assoc($res)) {
    $rows[] = $r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Graph Page - TP Dashboard</title>
    <link rel="stylesheet" href="templatemo-graph-page.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        /* small helpers */
        .action-inline { display:inline-block; margin-inline-end:8px; }
        .table-wrap { overflow-x:auto; }
        .cta-button{background:var(--primary);color:#fff;padding:10px 18px;border-radius:6px;text-decoration:none}
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="navbar">
        <div class="nav-container">
            <a href="#home" class="logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 13h2v8H3zm4-8h2v13H7zm4-2h2v15h-2zm4 4h2v11h-2zm4-2h2v13h-2z"/>
                    </svg>
                </div>
                <span class="logo-text">Graph Page</span>
            </a>
            <ul class="nav-links">
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#dashboard">Dashboard</a></li>
                <li><a href="#analytics">Analytics</a></li>
                <li><a href="#reports">Reports</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <a href="https://www.google.com/search" target="_blank" rel="noopener" title="Search">
                <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
            </a>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
        <ul class="nav-links-mobile" id="navLinksMobile">
            <li><a href="#home" class="active">Home</a></li>
            <li><a href="#dashboard">Dashboard</a></li>
            <li><a href="#analytics">Analytics</a></li>
            <li><a href="#reports">Reports</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-bg"></div>
        <div class="geometric-shapes">
            <div class="shape shape1"></div>
            <div class="shape shape2"></div>
            <div class="shape shape3"></div>
            <div class="shape shape4"></div>
            <div class="shape shape5"></div>
            <div class="shape shape6"></div>
        </div>
        
        <div class="hero-content container">
            <div class="hero-text">
                <h1>Data Analytics<br>Dashboard</h1>
                <p>Transform your data into actionable insights with our TP management dashboard.</p>
                <a href="#dashboard" class="cta-button">Go to Dashboard</a>
            </div>
        </div>
    </section>

    <!-- Dashboard Section -->
    <section class="dashboard-section" id="dashboard">
        <div class="dashboard-container container">
            <h2 class="section-title">Dashboard Overview</h2>
            <!-- Stats Cards (static placeholders) -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header"><div class="stat-icon">📊</div><div class="stat-title">Total TP</div></div>
                    <div class="stat-value"><?php echo count($rows); ?></div>
                    <div class="stat-description">Total number of TP modules</div>
                </div>
                <div class="stat-card">
                    <div class="stat-header"><div class="stat-icon">👥</div><div class="stat-title">Active</div></div>
                    <div class="stat-value">—</div>
                    <div class="stat-description">Placeholder metric</div>
                </div>
                <div class="stat-card">
                    <div class="stat-header"><div class="stat-icon">🎯</div><div class="stat-title">On Time</div></div>
                    <div class="stat-value">—</div>
                    <div class="stat-description">Placeholder metric</div>
                </div>
            </div>

            <!-- Our dynamic table inside the dashboard -->
            <div class="my-4 table-wrap">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4>TP Module Records</h4>
                    <a href="create.php" class="btn btn-primary">Tambah TP</a>
                </div>
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>id_TP</th>
                            <th>Judul</th>
                            <th>Sub_Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal_Post</th>
                            <th>Deadline_TP</th>
                            <th>Deskripsi_TP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($rows) === 0): ?>
                            <tr><td colspan="8" class="text-center">No records found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($rows as $data): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($data['id_TP']); ?></td>
                                    <td><?php echo htmlspecialchars($data['Judul']); ?></td>
                                    <td><?php echo htmlspecialchars($data['Sub_Judul']); ?></td>
                                    <td><?php echo htmlspecialchars($data['Kategori']); ?></td>
                                    <td><?php echo htmlspecialchars($data['Tanggal_Post']); ?></td>
                                    <td><?php echo htmlspecialchars($data['Deadline_TP']); ?></td>
                                    <td><?php echo htmlspecialchars($data['Deskripsi_TP']); ?></td>
                                    <td>
                                        <a class="action-inline btn btn-sm btn-outline-secondary" href="update.php?id_TP=<?php echo urlencode($data['id_TP']); ?>">Edit</a>
                                        <form class="action-inline" method="post" action="index.php" onsubmit="return confirm('Are you sure to delete this item?');">
                                            <input type="hidden" name="delete_id" value="<?php echo htmlspecialchars($data['id_TP']); ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Analytics Section (static template content) -->
    <section class="analytics-section" id="analytics">
        <div class="dashboard-container container">
            <h2 class="section-title">Advanced Analytics</h2>
            <div class="metrics-grid">
                <div class="metric-item"><div class="metric-value">2.4M</div><div class="metric-label">Page Views</div></div>
                <div class="metric-item"><div class="metric-value">156K</div><div class="metric-label">Unique Visitors</div></div>
                <div class="metric-item"><div class="metric-value">4.2min</div><div class="metric-label">Avg Session</div></div>
            </div>
        </div>
    </section>

    <!-- Reports Section (static) -->
    <section class="reports-section" id="reports">
        <div class="dashboard-container container">
            <h2 class="section-title">Reports & Insights</h2>
            <div class="info-grid">
                <div class="info-card"><h3 class="info-title">Business Intelligence</h3><div class="info-value">98.5%</div></div>
                <div class="info-card"><h3 class="info-title">Mobile Analytics</h3><div class="info-value">2.4M</div></div>
            </div>
        </div>
    </section>

    <!-- Contact Section (static) -->
    <section class="contact-section" id="contact">
        <div class="dashboard-container container">
            <h2 class="section-title">Get In Touch</h2>
            <div class="contact-grid">
                <div class="contact-form">
                    <h3>Send us a Message</h3>
                    <form id="contactForm">
                        <div class="form-group"><label for="name">Full Name</label><input type="text" id="name" name="name" required></div>
                        <div class="form-group"><label for="email">Email</label><input type="email" id="email" name="email" required></div>
                        <button type="submit" class="cta-button" style="width:100%">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <p class="copyright">© 2026 Graph Page. All rights reserved. | Designed by TemplateMo</p>
        </div>
    </footer>

    <script src="templatemo-graph-script.js"></script>
</body>
</html>