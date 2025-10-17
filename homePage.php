<?php
session_set_cookie_params(0, "/", "", false, true);
session_start();
// Langsung keluar saat tidak memiliki user_id
if (!isset($_SESSION['user_id'])) {
    header("Location: formlogin.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Koneksi database
$connect = mysqli_connect("localhost", "phpmyadmin", " ", "suaratersembunyi");
if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil profil user
$result = mysqli_query($connect, "SELECT * FROM profiles WHERE user_id = '$user_id'");
$profile = mysqli_fetch_assoc($result);


/// Ambil kata kunci pencarian dan kategori dari URL
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

// Bangun query dasar
$sql = "
    SELECT posts.*, users.nama AS username,
           (SELECT COUNT(*) FROM likes WHERE likes.post_id = posts.id) AS likes_count
    FROM posts
    JOIN users ON posts.user_id = users.id
";

$conditions = [];
$params = [];
$types = "";

// Tambahkan kondisi filter jika ada
if ($search !== '') {
    $conditions[] = "posts.title LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

if ($category !== '') {
    $conditions[] = "posts.category = ?";
    $params[] = $category;
    $types .= "s";
}

// Gabungkan semua kondisi ke dalam query utama
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY posts.created_at DESC";

// Eksekusi dengan Prepared Statement untuk keamanan maksimal
$stmt = mysqli_prepare($connect, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$posts_result = mysqli_stmt_get_result($stmt);

?>
<!DOCTYPE html>
<html lang="id">
  <head>
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />
    <link rel="stylesheet" href="./styleHomePage.css" />
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Suara Tersembunyi</title>
    <style>
      /* Jika ada style kecil yang ingin override cepat, bisa ditaruh di sini.
         Tetapi file utama styling ada di styleHomePage.css */
    </style>
  </head>

  <style>
  .active-cat {
    color: #ffd966 !important;
    font-weight: bold;
  }
  </style>

  <body>
    <nav id="navbar"></nav>

    <script>
      fetch("navbar.php")
        .then((res) => res.text())
        .then((html) => {
          document.getElementById("navbar").outerHTML = html;
        });
    </script>

    <nav id="header"></nav>

    <script>
      fetch("header.php")
        .then((res) => res.text())
        .then((html) => {
          document.getElementById("header").outerHTML = html;
        });
    </script>

    <div class="searchbar2">
      <!-- tambahkan method GET dan name supaya PHP bisa membaca pencarian -->
      <form class="searchForm" method="GET" action="homePage.php">
        <input
          type="text"
          placeholder="Cari sesuatu..."
          class="search-input"
          id="searchBar"
          name="search"
          value="<?php echo htmlspecialchars($search); ?>"
        />
      </form>
    </div>

    <div class="div-mobileCategoryBar">
      <div class="mobileCategoryBar">
        <a href="homePage.php?category=Pendidikan" class="<?php echo ($category == 'Pendidikan') ? 'active-cat' : ''; ?>">#Pendidikan</a>
        <a href="homePage.php?category=Kesehatan" class="<?php echo ($category == 'Kesehatan') ? 'active-cat' : ''; ?>">#Kesehatan</a>
        <a href="homePage.php?category=Ekonomi" class="<?php echo ($category == 'Ekonomi') ? 'active-cat' : ''; ?>">#Ekonomi</a>
        <a href="homePage.php?category=Lain-lain" class="<?php echo ($category == 'Lain-lain') ? 'active-cat' : ''; ?>">#Lain-lain</a>
      </div>
    </div>

    <div class="container">
      <div class="space"></div>
      <div class="sidebarLeft">
    <h2 class="sidebarTitle">Categories</h2>

    <div class="categoryItem">
      <a href="homePage.php?category=Pendidikan" class="categoryLink <?php echo ($category == 'Pendidikan') ? 'active-cat' : ''; ?>">
        #Pendidikan
        <p class="categoryDesc">
          Membuka peluang masa depan lewat pendidikan layak.
        </p>
      </a>
    </div>
    <hr />
    <div class="categoryItem">
      <a href="homePage.php?category=Kesehatan" class="categoryLink <?php echo ($category == 'Kesehatan') ? 'active-cat' : ''; ?>">
        #Kesehatan
        <p class="categoryDesc">
          Meningkatkan kualitas hidup melalui akses kesehatan.
        </p>
      </a>
    </div>
    <hr />
    <div class="categoryItem">
      <a href="homePage.php?category=Ekonomi" class="categoryLink <?php echo ($category == 'Ekonomi') ? 'active-cat' : ''; ?>">
        #Ekonomi
        <p class="categoryDesc">
          Mendorong kemandirian finansial dan kesejahteraan bersama.
        </p>
      </a>
    </div>
    <hr />
    <div class="categoryItem">
      <a href="homePage.php?category=Lain-lain" class="categoryLink <?php echo ($category == 'Lain-lain') ? 'active-cat' : ''; ?>">
        #Lain lain
        <p class="categoryDesc">Topik bebas yang tetap membawa dampak.</p>
      </a>
    </div>
</div>

      <div class="feedWrapper">
        <?php
        if (mysqli_num_rows($posts_result) > 0) {
            while ($post = mysqli_fetch_assoc($posts_result)) {

                // Cek apakah user sudah like
                $liked_query = mysqli_query($connect, "SELECT * FROM likes WHERE user_id='$user_id' AND post_id='{$post['id']}'");
                $liked = mysqli_num_rows($liked_query) > 0;
                $like_label = $liked ? '❤️ Liked' : '👍 Like';

                // Buka feed card
                echo '<div class="feedCard" style=" color: white;">';
                echo '  <div style="display: flex; align-items: center;">';
                echo '      <a href="#" style="display: flex; align-items: center; text-decoration: none; color: #e8dbbc;">';
                echo '          <img src="./asset/acc icon.png" alt="acc img" class="accIcon" style="margin-left: 0; width: 40px; height: 40px;">';
                echo '      </a>';
                echo '      <div style="margin-left: 10px;">';
                echo '          <a href="" style="display: flex; align-items: center; text-decoration: none; color: #e8dbbc;">';
                echo '              <p style="font-size: 20px;">' . htmlspecialchars($post['username']) . '</p>';
                echo '          </a>';
                echo '          <a href="" style="font-size: 13px; color: #e8dbbc;"><p style="font-size: 13px; color: #e8dbbc;">#' . htmlspecialchars($post['category']) . '</p></a>';
                echo '      </div>';
                echo '  </div>';

                // Konten postingan
                echo '  <div class="postContent">';
                echo '      <h1 style="margin: 10px 0; padding-bottom: 15px;">' . htmlspecialchars($post['title']) . '</h1>';
                echo '      <p>' . nl2br(htmlspecialchars($post['content'])) . '</p>';

                // Jika ada gambar
                if (!empty($post['image'])) {
                    echo '  <div class="postImg">';
                    echo '      <img src="uploads/' . htmlspecialchars($post['image']) . '" alt="">';
                    echo '  </div>';
                }

                // Tombol like
                echo '      <form action="like_post.php" method="POST" style="display:inline;">';
                echo '          <input type="hidden" name="post_id" value="' . $post['id'] . '">';
                echo '          <br><button type="submit" class="like-btn">' . $like_label . ' (' . $post['likes_count'] . ')</button>';
                echo '      </form>';
                echo '  </div>'; // end postContent

                // Komentar
                $post_id = (int)$post['id'];
                $comments_query = mysqli_query($connect, "
                    SELECT comments.*, users.nama AS commenter
                    FROM comments
                    JOIN users ON comments.user_id = users.id
                    WHERE comments.post_id = $post_id
                    ORDER BY comments.created_at ASC
                ");

                echo '<div class="comments">';
                echo '<h4>Komentar:</h4>';

                if (mysqli_num_rows($comments_query) > 0) {
                    while ($comment = mysqli_fetch_assoc($comments_query)) {
                        echo '<div class="comment">';
                        echo '<strong>' . htmlspecialchars($comment['commenter']) . ':</strong> ';
                        echo htmlspecialchars($comment['comment_text']);
                        echo '<br><small>' . date("d M Y, H:i", strtotime($comment['created_at'])) . '</small>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>Belum ada komentar.</p>';
                }

                // Form tambah komentar
                echo '<form action="add_comment.php" method="POST" class="comment-form">';
                echo '<input type="hidden" name="post_id" value="' . $post_id . '">';
                echo '<textarea name="content" rows="2" placeholder="Tulis komentar..."></textarea><br>';
                echo '<button type="submit">💬 Kirim</button>';
                echo '</form>';

                echo '</div>'; // end comments
                echo '</div>'; // end feedCard
            }
        } else {
            echo "<p>Belum ada postingan...</p>";
        }
        ?>
      </div>

      <div class="space"></div>
    </div>

    <div class="mobileNav">
      <a href="./homePage.php"><i class="fa-solid fa-house"></i></a>
      <a href="./post.php"><i class="fa-solid fa-square-plus"></i></a>
      <a href="#"><i class="fa-solid fa-language"></i></a>
      <a href="./accPage.php"><i class="fa-solid fa-user"></i></a>
    </div>
    <div id="bottomNav"></div>
    <!-- ✅ MINI ACCOUNT MENU (HARUS DI SINI, DI LUAR <a> NAV ITEM) -->
    <div id="mobileAccountMenu" class="mobile-account-menu" style="display: none;">
        <a href="accPage.php" class="mobile-account-item">👤 My Account</a>
        <a href="logout.php" class="mobile-account-item">🚪 Logout</a>
    </div>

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
    fetch("bottomNav.php")
    .then(res => res.text())
    .then(html => {
        document.getElementById("bottomNav").outerHTML = html;

        const currentPage = window.location.pathname.split("/").pop().replace(".html", "").replace(".php", "");
        document.querySelectorAll(".mobileBottomNav .nav-item").forEach(item => {
            if (item.getAttribute("data-tab") === currentPage) {
                item.classList.add("active");
            }
        });
    });
    </script>

    <script>
        function toggleLike(btn) {
            btn.classList.toggle("liked");

            const icon = btn.querySelector("i");
            const text = btn.querySelector(".likeText");

            if (btn.classList.contains("liked")) {
                icon.className = "fa-solid fa-heart"; 
                text.textContent = "Liked (1)"; 
            } else {
                text.textContent = "Like";
            }
        }
    </script>

    <div id="modalOverlay" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <button class="modal-close" onclick="closeModal()">×</button>
            <div id="modalContent">Loading...</div>
        </div>
    </div>

    <script>
        function openPostModal() {
            document.getElementById("modalOverlay").style.display = "flex";

            fetch("post.php")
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
    <div id="footer"></div>

    <script>
    fetch("footer.php")
        .then(res => res.text())
        .then((html) => {
            document.getElementById("footer").outerHTML = html;
        });
    </script>

  </body>
</html>
