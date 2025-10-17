<?php
// posts_by_province.php
session_set_cookie_params(0, "/", "", false, true);
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: formlogin.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Koneksi ke database
$connect = mysqli_connect("localhost", "phpmyadmin", " ", "suaratersembunyi");
if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// --- Ambil nama provinsi dari URL
$province = isset($_GET['province']) ? trim($_GET['province']) : '';

if ($province === '') {
    echo "<script>alert('Provinsi tidak ditemukan!'); window.location='impact_map.php';</script>";
    exit;
}

// Cegah SQL injection
$safe_province = mysqli_real_escape_string($connect, $province);

// --- Query posting berdasarkan lokasi
$query = "
    SELECT posts.*, users.nama AS username,
           (SELECT COUNT(*) FROM likes WHERE likes.post_id = posts.id) AS likes_count
    FROM posts
    JOIN users ON posts.user_id = users.id
    WHERE posts.location = '$safe_province'
    ORDER BY posts.created_at DESC
";
$posts_result = mysqli_query($connect, $query);
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Postingan — <?php echo htmlspecialchars($province); ?></title>

    <link
      rel="preconnect"
      href="https://fonts.googleapis.com"
    />
    <link
      rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />
    <link rel="stylesheet" href="./styleHomePage.css" />
  </head>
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

    <div class="container">
      <div class="space"></div>
      <div class="sidebarLeft">
        <h2 class="sidebarTitle">📍 <?php echo htmlspecialchars($province); ?></h2>
        <p class="categoryDesc">Menampilkan postingan dari wilayah ini.</p>
        <hr />
        <a href="impact_map.php" class="categoryLink">← Kembali ke peta</a>
      </div>

      <div class="feedWrapper">
        <?php
        if (mysqli_num_rows($posts_result) > 0) {
            while ($post = mysqli_fetch_assoc($posts_result)) {
                $post_id = $post['id'];

                // Cek apakah user sudah like
                $liked_query = mysqli_query($connect, "SELECT * FROM likes WHERE user_id='$user_id' AND post_id='$post_id'");
                $liked = mysqli_num_rows($liked_query) > 0;
                $like_label = $liked ? '❤️ Liked' : '👍 Like';

                echo '<div class="feedCard">';
                echo '  <div style="display: flex; align-items: center;">';
                echo '      <img src="./asset/acc icon.png" alt="acc" class="accIcon" style="margin-left:0; width:40px; height:40px;">';
                echo '      <div style="margin-left:10px;">';
                echo '          <p style="font-size:20px; color:#e8dbbc;">' . htmlspecialchars($post['username']) . '</p>';
                echo '          <p style="font-size:13px; color:#e8dbbc;">#' . htmlspecialchars($post['category']) . '</p>';
                echo '      </div>';
                echo '  </div>';

                // konten posting
                echo '  <div class="postContent">';
                echo '      <h1 style="margin:10px 0;">' . htmlspecialchars($post['title']) . '</h1>';
                echo '      <p>' . nl2br(htmlspecialchars($post['content'])) . '</p>';

                if (!empty($post['image'])) {
                    echo '  <div class="postImg">';
                    echo '      <img src="uploads/' . htmlspecialchars($post['image']) . '" alt="">';
                    echo '  </div>';
                }

                echo '      <form action="like_post.php" method="POST" style="display:inline;">';
                echo '          <input type="hidden" name="post_id" value="' . $post_id . '">';
                echo '          <br><button type="submit" class="like-btn">' . $like_label . ' (' . $post['likes_count'] . ')</button>';
                echo '      </form>';
                echo '  </div>';

                // Komentar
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

                // form tambah komentar
                echo '<form action="add_comment.php" method="POST" class="comment-form">';
                echo '<input type="hidden" name="post_id" value="' . $post_id . '">';
                echo '<textarea name="content" rows="2" placeholder="Tulis komentar..."></textarea><br>';
                echo '<button type="submit">💬 Kirim</button>';
                echo '</form>';

                echo '</div>'; // comments
                echo '</div>'; // feedCard
            }
        } else {
            echo "<p>Tidak ada postingan di provinsi ini.</p>";
        }
        ?>
      </div>

      <div class="space"></div>
    </div>

    <div class="mobileNav">
      <a href="./homePage.php"><i class="fa-solid fa-house"></i></a>
      <a href="./post.php"><i class="fa-solid fa-square-plus"></i></a>
      <a href="./impact_map.php"><i class="fa-solid fa-map-location-dot"></i></a>
      <a href="./accPage.php"><i class="fa-solid fa-user"></i></a>
    </div>

    <div id="bottomNav"></div>

    <div id="modalOverlay" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <button class="modal-close" onclick="closeModal()">×</button>
            <div id="modalContent">Loading...</div>
        </div>
    </div>

    <script>
      fetch("bottomNav.php")
        .then(res => res.text())
        .then(html => {
          document.getElementById("bottomNav").outerHTML = html;
        });
    </script>

    <div id="footer"></div>
    <script>
      fetch("footer.php")
        .then(res => res.text())
        .then(html => {
          document.getElementById("footer").outerHTML = html;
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
