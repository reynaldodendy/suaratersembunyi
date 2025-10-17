<?php
session_set_cookie_params(0, "/", "", false, true);
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: formlogin.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// === Koneksi Database ===
$connect = mysqli_connect("localhost", "phpmyadmin", " ", "suaratersembunyi");
if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// === Ambil profil user (opsional) ===
$result = mysqli_query($connect, "SELECT * FROM profiles WHERE user_id = '$user_id'");
$profile = mysqli_fetch_assoc($result);

// === Ambil kata kunci pencarian & kategori filter ===
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

// === Query untuk tipe Cerita ===
$where = "WHERE posts.type = 'Pertanyaan'";
if ($search !== '') {
    $safe_search = mysqli_real_escape_string($connect, $search);
    $where .= " AND posts.title LIKE '%$safe_search%'";
}
if ($category !== '') {
    $safe_category = mysqli_real_escape_string($connect, $category);
    $where .= " AND posts.category = '$safe_category'";
}

$query = "
    SELECT posts.*, users.nama AS username,
           (SELECT COUNT(*) FROM likes WHERE likes.post_id = posts.id) AS likes_count
    FROM posts
    JOIN users ON posts.user_id = users.id
    $where
    ORDER BY posts.created_at DESC
";
$posts_result = mysqli_query($connect, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cerita | Suara Tersembunyi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./styleHomePage.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <!-- NAVBAR -->
    <nav id="navbar"></nav>
    <script>
        fetch("navbar.php")
            .then(res => res.text())
            .then(html => { document.getElementById("navbar").outerHTML = html; });
    </script>

    <!-- HEADER -->
    <nav id="header"></nav>
    <script>
        fetch("header.php")
            .then(res => res.text())
            .then(html => { document.getElementById("header").outerHTML = html; });
    </script>

    <!-- SEARCH BAR -->
    <div class="searchbar2">
        <form class="searchForm" method="GET" action="ceritaPage.php">
            <input
                type="text"
                placeholder="Cari cerita..."
                class="search-input"
                name="search"
                value="<?php echo htmlspecialchars($search); ?>"
            />
        </form>
    </div>

    <div id="modalOverlay" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <button class="modal-close" onclick="closeModal()">×</button>
            <div id="modalContent">Loading...</div>
        </div>
    </div>

    <!-- MOBILE CATEGORY BAR -->
    <div class="div-mobileCategoryBar">
        <div class="mobileCategoryBar">
            <a href="ceritaPage.php?category=Pendidikan" class="<?php echo ($category == 'Pendidikan') ? 'active-cat' : ''; ?>">#Pendidikan</a>
            <a href="ceritaPage.php?category=Kesehatan" class="<?php echo ($category == 'Kesehatan') ? 'active-cat' : ''; ?>">#Kesehatan</a>
            <a href="ceritaPage.php?category=Ekonomi" class="<?php echo ($category == 'Ekonomi') ? 'active-cat' : ''; ?>">#Ekonomi</a>
            <a href="ceritaPage.php?category=Lain-lain" class="<?php echo ($category == 'Lain-lain') ? 'active-cat' : ''; ?>">#Lain-lain</a>
        </div>
    </div>

    <!-- CONTAINER -->
    <div class="container">
        <div class="space"></div>

        <!-- SIDEBAR -->
        <div class="sidebarLeft">
            <h2 class="sidebarTitle">Categories</h2>

            <div class="categoryItem">
                <a href="ceritaPage.php?category=Pendidikan" class="categoryLink <?php echo ($category == 'Pendidikan') ? 'active-cat' : ''; ?>">
                    #Pendidikan
                    <p class="categoryDesc">Cerita seputar pendidikan dan pembelajaran.</p>
                </a>
            </div>
            <hr />
            <div class="categoryItem">
                <a href="ceritaPage.php?category=Kesehatan" class="categoryLink <?php echo ($category == 'Kesehatan') ? 'active-cat' : ''; ?>">
                    #Kesehatan
                    <p class="categoryDesc">Cerita tentang kesehatan dan kesejahteraan hidup.</p>
                </a>
            </div>
            <hr />
            <div class="categoryItem">
                <a href="ceritaPage.php?category=Ekonomi" class="categoryLink <?php echo ($category == 'Ekonomi') ? 'active-cat' : ''; ?>">
                    #Ekonomi
                    <p class="categoryDesc">Cerita seputar ekonomi dan kesejahteraan masyarakat.</p>
                </a>
            </div>
            <hr />
            <div class="categoryItem">
                <a href="ceritaPage.php?category=Lain-lain" class="categoryLink <?php echo ($category == 'Lain-lain') ? 'active-cat' : ''; ?>">
                    #Lain-lain
                    <p class="categoryDesc">Cerita lain yang tetap menginspirasi.</p>
                </a>
            </div>
        </div>

        <!-- FEED WRAPPER -->
        <div class="feedWrapper">
            <h2 style="color: #e8dbbc; text-align: center;">❔ Pertanyaan Pengguna</h2>
            <br>
            <?php
            if (mysqli_num_rows($posts_result) > 0) {
                while ($post = mysqli_fetch_assoc($posts_result)) {
                    $liked_query = mysqli_query($connect, "SELECT * FROM likes WHERE user_id='$user_id' AND post_id='{$post['id']}'");
                    $liked = mysqli_num_rows($liked_query) > 0;
                    $like_label = $liked ? '❤️ Liked' : '👍 Like';

                    echo '<div class="feedCard">';
                    echo '  <div style="display: flex; align-items: center;">';
                    echo '      <img src="./asset/acc icon.png" class="accIcon" style="width: 40px; height: 40px;">';
                    echo '      <div style="margin-left: 10px;">';
                    echo '          <p style="font-size: 20px; color: #e8dbbc;">' . htmlspecialchars($post['username']) . '</p>';
                    echo '          <p style="font-size: 13px; color: #e8dbbc;">#' . htmlspecialchars($post['category']) . '</p>';
                    echo '      </div>';
                    echo '  </div>';

                    echo '  <div class="postContent">';
                    echo '      <h1 style="margin: 10px 0;">' . htmlspecialchars($post['title']) . '</h1>';
                    echo '      <p>' . nl2br(htmlspecialchars($post['content'])) . '</p>';

                    if (!empty($post['image'])) {
                        echo '  <div class="postImg">';
                        echo '      <img src="uploads/' . htmlspecialchars($post['image']) . '" alt="">';
                        echo '  </div>';
                    }

                    echo '      <form action="like_post.php" method="POST" style="display:inline;">';
                    echo '          <input type="hidden" name="post_id" value="' . $post['id'] . '">';
                    echo '          <button type="submit" class="like-btn">' . $like_label . ' (' . $post['likes_count'] . ')</button>';
                    echo '      </form>';
                    echo '  </div>';
                    echo '</div>';
                }
            } else {
                echo "<p style='color:#e8dbbc; text-align:center;'>Belum ada cerita di kategori ini...</p>";
            }
            ?>
        </div>

        <div class="space"></div>
    </div>

    <!-- NAVIGASI BAWAH -->
    <div class="mobileNav">
        <a href="./homePage.php"><i class="fa-solid fa-house"></i></a>
        <a href="./post.php"><i class="fa-solid fa-square-plus"></i></a>
        <a href="#"><i class="fa-solid fa-language"></i></a>
        <a href="./accPage.php"><i class="fa-solid fa-user"></i></a>
    </div>

    <!-- FOOTER -->
    <div id="footer"></div>
    <script>
    fetch("footer.php")
        .then(res => res.text())
        .then(html => {
            document.getElementById("footer").outerHTML = html;
        });
    </script>

    <style>
        /* Highlight kategori aktif */
        .active-cat {
            color: #ffd966 !important;
            font-weight: bold;
        }
    </style>
    <script>
        function toggleAccountMenu(e) {
            const menu = document.getElementById("accountMenu");
            const rect = e.target.getBoundingClientRect();

            menu.style.display = menu.style.display === "block" ? "none" : "block";
            menu.style.position = "fixed";
            menu.style.top = rect.bottom + "px";
            menu.style.left = rect.left - 50 + "px"; /* geser sedikit agar lebih center */
        }

        // Tutup jika klik area lain
        document.addEventListener("click", function(e) {
            const menu = document.getElementById("accountMenu");
            if (!e.target.closest(".accIcon") && !e.target.closest(".account-menu")) {
                menu.style.display = "none";
            }
        });
    </script>
    <script>
        function toggleBurgerMenu() {
            const menu = document.getElementById("burgerMenu");
            menu.style.display = menu.style.display === "block" ? "none" : "block";
        }

        // Click outside closes menu
        document.addEventListener("click", function(e) {
            if (!e.target.closest(".burgerWrapper") && !e.target.closest("#burgerMenu")) {
                document.getElementById("burgerMenu").style.display = "none";
            }
        });
    </script>
    <script>
        function openPostModal() {
            document.getElementById("modalOverlay").style.display = "flex";

            fetch("post.html")
                .then(res => res.text())
                .then(html => {
                    document.getElementById("modalContent").innerHTML = html;
                });
        }

        function closeModal() {
            document.getElementById("modalOverlay").style.display = "none";
        }
        document.getElementById("modalOverlay").addEventListener("click", function(e) {
            if (!e.target.closest(".modal-box")) {
                closeModal();
            }
        });
    </script>
    <script>
        fetch("bottomNav.html")
        .then(res => res.text())
        .then(html => {
            document.getElementById("bottomNav").outerHTML = html;

            const currentPage = window.location.pathname.split("/").pop().replace(".html", "");
            document.querySelectorAll(".mobileBottomNav .nav-item").forEach(item => {
                if (item.getAttribute("data-tab") === currentPage) {
                    item.classList.add("active");
                }
            });
        });
    </script>
    <script>
        function openMobileAccountMenu(event) {
            event.preventDefault();
            event.stopPropagation();

            const menu = document.getElementById("mobileAccountMenu");
            const icon = event.currentTarget.querySelector("img");
            const rect = icon.getBoundingClientRect();

            // ✅ Posisi popover tepat di atas icon
            menu.style.position = "fixed";
            menu.style.left = (rect.left - 100)+"px";
            menu.style.top = (rect.top - 100) + "px";
            menu.style.display = "block";

            // ✅ Klik luar → tutup
            document.addEventListener("click", function close(e) {
                if (!e.target.closest("#mobileAccountMenu") && !e.target.closest(".nav-item")) {
                    menu.style.display = "none";
                    document.removeEventListener("click", close);
                }
            });
        }
    </script>
    <script>
    function openPostModal() {
            document.getElementById("modalOverlay").style.display = "flex";
            fetch("post.php")
                .then(res => res.text())
                .then(html => {
                    document.getElementById("modalContent").innerHTML = html;
                });
        }
    </script>
</body>
</html>
