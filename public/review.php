<?php
session_start();
include '../includes/config.php';

$success_msg = '';
$error_msg = '';

// Handle submit review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $komentar = trim($_POST['komentar'] ?? '');
    $rating = intval($_POST['rating'] ?? 0);
    
    // Validasi
    if (empty($komentar) || empty($rating)) {
        $error_msg = 'Silakan isi rating dan komentar!';
    } elseif ($rating < 1 || $rating > 5) {
        $error_msg = 'Rating harus antara 1-5!';
    } else {
        // Ambil ID_PELANGGAN dari session (jika customer login)
        $id_pelanggan = isset($_SESSION['id_pelanggan']) ? $_SESSION['id_pelanggan'] : NULL;
        
        // Generate ID_ULASAN
        $stmt = $conn->prepare("SELECT MAX(CAST(SUBSTRING(ID_ULASAN, 3) AS UNSIGNED)) as max_id FROM ULASAN");
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $next_id = ($row['max_id'] ?? 0) + 1;
        $id_ulasan = 'UL' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
        
        // Insert ke ULASAN table
        $insert_stmt = $conn->prepare("
            INSERT INTO ULASAN (ID_ULASAN, ID_PELANGGAN, KOMENTAR, RATING)
            VALUES (?, ?, ?, ?)
        ");
        $insert_stmt->bind_param("sisi", $id_ulasan, $id_pelanggan, $komentar, $rating);
        
        if ($insert_stmt->execute()) {
            $success_msg = '✅ Terima kasih! Review Anda telah di-posting!';
            $_POST['komentar'] = '';
            $_POST['rating'] = '';
        } else {
            $error_msg = '❌ Gagal submit review: ' . $conn->error;
        }
    }
}

// Ambil semua ulasan dari database
$ulasan_result = $conn->query("
    SELECT u.ID_ULASAN, u.RATING, u.KOMENTAR, p.NAMA_PELANGGAN
    FROM ULASAN u
    LEFT JOIN PELANGGAN p ON u.ID_PELANGGAN = p.ID_PELANGGAN
    ORDER BY u.ID_ULASAN DESC
    LIMIT 10
");
$ulasan_list = [];
while ($row = $ulasan_result->fetch_assoc()) {
    $ulasan_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review - Ibiza Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="main-container">
        
        <section id="review-hero" class="review-section-bg">
            <nav>
                <div class="menu-icon"><i class="fas fa-bars text-gold"></i></div>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="contact.php">Contact Us</a>
                    <a href="review.php" class="active">Review</a>
                </div>
                <div class="auth-buttons">
                    <a href="../auth/login.php" class="btn">Login</a>
                </div>
            </nav>

            <div class="review-wrapper">
                <div class="review-header-text">
                    <h2 class="serif-font">Share Your Experience</h2>
                    <p>Pendapat Anda membantu kami menjadi lebih baik</p>
                </div>

                <div class="review-card-form">
                    <?php if (!empty($success_msg)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($error_msg)): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
                        </div>
                    <?php endif; ?>

                    <div class="user-info-review">
                        <div class="user-avatar-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="user-details">
                            <h5><?php echo isset($_SESSION['nama_pelanggan']) ? $_SESSION['nama_pelanggan'] : 'Guest User'; ?></h5>
                            <span><?php echo isset($_SESSION['logged_in']) ? '✓ Verified Customer' : 'posting publicly'; ?></span>
                        </div>
                    </div>

                    <form method="POST" action="">
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5" /><label for="star5" title="Perfect">★★★★★</label>
                            <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="Great">★★★★</label>
                            <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="Good">★★★</label>
                            <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="Bad">★★</label>
                            <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="Poor">★</label>
                        </div>

                        <div class="form-group">
                            <textarea name="komentar" rows="5" placeholder="Share details of your own experience at this place..." required></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="reset" class="btn-cancel">Cancel</button>
                            <button type="submit" name="submit_review" class="btn-post">Post Review</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <section id="reviews">
            <div class="review-header">
                <h4>WHAT OTHERS SAY</h4>
                <h2>RECENT REVIEWS</h2>
            </div>
            <div class="reviews-container">
                <?php if (empty($ulasan_list)): ?>
                    <p style="text-align: center; color: #999; grid-column: 1/-1;">Belum ada review. Jadilah yang pertama!</p>
                <?php else: ?>
                    <?php foreach ($ulasan_list as $review): ?>
                        <div class="review-card">
                            <div class="avatar" style="background: linear-gradient(135deg, #d4af37, #ffd700);">
                                <span style="font-size: 2rem;">😊</span>
                            </div>
                            <div class="stars-static text-gold">
                                <?php for ($i = 0; $i < $review['RATING']; $i++): ?>
                                    <i class="fas fa-star"></i>
                                <?php endfor; ?>
                                <?php if ($review['RATING'] < 5): ?>
                                    <?php for ($i = $review['RATING']; $i < 5; $i++): ?>
                                        <i class="fas fa-star" style="opacity: 0.3;"></i>
                                    <?php endfor; ?>
                                <?php endif; ?>
                            </div>
                            <p class="review-text">"<?php echo htmlspecialchars($review['KOMENTAR']); ?>"</p>
                            <p class="client-name"><?php echo $review['NAMA_PELANGGAN'] ?? 'Anonymous'; ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <section class="footer-section">
            <div class="footer-bottom">
                <h2 class="serif-font">CONTACT US</h2>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <h5>ADDRESS</h5>
                        <p>Ibiza Barbershop<br>Surabaya, Jawa Timur.</p>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <h5>EMAIL</h5>
                        <p>ibizabarbershop@gmail.com</p>
                    </div>
                </div>
                <div class="copyright">
                    &copy; Copyright Ibiza Barbershop 2024
                </div>
            </div>
        </section>

    </div>

</body>
</html>
