<?php
session_set_cookie_params(0, "/", "", false, true);
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: formlogin.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

$connect = mysqli_connect("localhost", "phpmyadmin", " ", "suaratersembunyi");
if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 🔹 Ambil data profil user
$result = mysqli_query($connect, "SELECT * FROM profiles WHERE user_id = '$user_id'");
$profile = mysqli_fetch_assoc($result);

// 🔹 Ambil postingan user
$post_query = mysqli_query($connect, "SELECT * FROM posts WHERE user_id = '$user_id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile User</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./styleHomePage.css" />

    <script src="https://kit.fontawesome.com/a2d9b6a55a.js" crossorigin="anonymous"></script>

    <style>
      .modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        justify-content: center;
        align-items: center;
      }
      .modal img {
        width: 300px;
        height: 300px;
        border-radius: 50%;
        border: 4px solid white;
        object-fit: cover;
        animation: zoomIn 0.3s ease;
      }
      @keyframes zoomIn {
        from {
          transform: scale(0.5);
          opacity: 0;
        }
        to {
          transform: scale(1);
          opacity: 1;
        }
      }
    </style>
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

    <!-- MAIN CONTENT -->
    <div class="container" style="align-items: center; display: block; max-width: 800px; justify-content: center;">
        <?php if ($profile): ?>
            <div style="display: flex; align-items: center; margin: 20px 0;">
                <?php $photo_path = "uploads/" . (!empty($profile['photo']) ? $profile['photo'] : "default.png"); ?>
                <img id="profileImage" src="<?php echo htmlspecialchars($photo_path); ?>" alt="Foto Profil" class="accIcon accIconBig" onclick="openModal()" width="150" height="150" style="border-radius:50%;">
                <h1 style="margin-left: 20px; color: #e8dbbc;"><?php echo htmlspecialchars($username); ?></h1>
            </div>
            <div style="max-width: 700px;">
                <p style="color: white;" class="p-accPage"><?php echo htmlspecialchars($profile['bio']); ?></p>
            </div>
            <a href="add_profile.php"><button class="editButton add">Add profile</button></a>
            <a href="edit_profile.php"><button class="editButton edit">Edit profile</button></a>
        <?php else: ?>
            <p style="color:white;">Kamu belum punya profil.</p>
            <a href="add_profile.php"><button class="editButton add">Add profile</button></a>
        <?php endif; ?>

        <hr style="margin: 20px 0; color: #3c4a4d;">

        <!-- 🔹 POSTINGAN USER -->
        <h2 style="color: #e8dbbc;">Postingan Kamu</h2><br>
        <?php if (mysqli_num_rows($post_query) > 0): ?>
            <?php while ($post = mysqli_fetch_assoc($post_query)): ?>
                <div class="feedCard">
                    <div class="postContent">
                        <h2 style="margin: 10px 0;"><?php echo htmlspecialchars($post['title']); ?></h2>
                        <p style="color:gray; font-size:0.9em;">Diposting pada: <?php echo htmlspecialchars($post['created_at']); ?></p>
                        <p style="max-width: 750px;"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                        <?php if (!empty($post['image'])): ?>
                        <div class="postImg">
                            <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="Gambar Postingan" style="max-width:100%; border-radius:10px;">
                        </div>
                        <?php endif; ?>
                        <div class="postLikeWrapper">
                            <button class="likeButton" onclick="toggleLike(this)">
                                <i class="fa-regular fa-heart"></i> <span class="likeText">Like</span>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color:white;">Kamu belum membuat postingan apa pun.</p>
        <?php endif; ?>
    </div>

    <!-- MOBILE NAV -->
    <div class="mobileNav">
        <a href="./homePage.php"><i class="fa-solid fa-house"></i></a>
        <a href="./post.php"><i class="fa-solid fa-square-plus"></i></a>
        <a href="#"><i class="fa-solid fa-language"></i></a>
        <a href="./profileuser.php"><i class="fa-solid fa-user"></i></a>
    </div>
    <div id="bottomNav"></div>
    <script>
    fetch("bottomNav.php")
      .then(res => res.text())
      .then(html => { document.getElementById("bottomNav").outerHTML = html; });
    </script>

    <!-- MODAL PROFIL ZOOM -->
    <div id="imageModal" class="modal" onclick="closeModal()">
        <img id="modalImg" src="">
    </div>

    <script>
    // Like Button
    function toggleLike(btn) {
        btn.classList.toggle("liked");
        const icon = btn.querySelector("i");
        const text = btn.querySelector(".likeText");
        if (btn.classList.contains("liked")) {
            icon.className = "fa-solid fa-heart";
            text.textContent = "Liked (1)";
        } else {
            icon.className = "fa-regular fa-heart";
            text.textContent = "Like";
        }
    }

    // Modal Foto Profil
    function openModal() {
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImg');
        const img = document.getElementById('profileImage');
        modal.style.display = 'flex';
        modalImg.src = img.src;
    }
    function closeModal() {
        document.getElementById('imageModal').style.display = 'none';
    }
    </script>

    <!-- FOOTER -->
    <div id="footer"></div>
    <script>
    fetch("footer.php")
      .then(res => res.text())
      .then(html => { document.getElementById("footer").outerHTML = html; });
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
</body>
</html>
