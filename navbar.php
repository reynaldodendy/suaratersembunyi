<?php
// --- safe navbar bootstrap ---
// Pastikan session sudah dimulai di halaman pemanggil. Jika nav dipakai sendiri, bisa start session juga.
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Pastikan $search ada (ambil dari halaman pemanggil jika ada, atau dari $_GET)
if (!isset($search)) {
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
}
?>

<div id="navbar">
    <div class="space"></div>
    <div id="mainNavbar">
        <a href="./homePage.php">
            <img src="./asset/Logo.png" alt="logo" id="logo">
        </a>
        <ul class="navMenu">
            <li>
                <a href="ceritaPage.php" style="display: flex; flex-direction: column; align-items: center; text-decoration: none;">
                    <img src="./asset/story-icon.png" alt="" class="navbarIcon">
                    <p>Kisah</p>
                </a>
            </li>
            <li>
                <a href="pertanyaanPage.php" style="display: flex; flex-direction: column; align-items: center; text-decoration: none;">
                    <img src="./asset/vtextwall-icon.png" alt="" class="navbarIcon">
                    <p>Skill</p>
                </a>
            </li>
            <li>
                <a href="impact_map.php" style="display: flex; flex-direction: column; align-items: center; text-decoration: none; width: 110px; text-align: center;">
                    <img src="./asset/impact-icon.png" alt="" class="navbarIcon">
                    <p>Peta Aktivitas</p>
                </a>
            </li>
        </ul>
        <form class="searchForm" method="GET" action="homePage.php">
        <input
            type="text"
            placeholder="Cari sesuatu..."
            class="search-input"
            id="searchBar"
            name="search"
            value="<?php echo htmlspecialchars($search); ?>"
        />
        <button type="submit" style="display:none;"></button>
        </form>
        <div style="display: flex; align-items: center;" class="div-navbarKanan">
            <div style="display: flex; flex-direction: column; align-items: center; width: 70px;">
                <div class="postWrapper">
                    <button id="addPostButton" type="button" onclick="openPostModal()">+</button>
                </div>
                <p>Add Post</p>
            </div>
            
            <!-- Trigger -->
            <a onclick="toggleAccountMenu(event)" style="cursor: pointer; margin-left: 20px;">
                <img src="./asset/acc icon.png" alt="" class="accIcon" style="margin: auto;">
                <p>Account</p>
            </a>

            <!-- Mini Account Dropdown -->
            <div id="accountMenu" class="account-menu" style="display: none;">
                <a href="profileuser.php" class="account-item">👤 My Account</a>
                <a href="logout.php" class="account-item">🚪 Logout</a>
            </div>
        </div>
    </div>
    <div class="space"></div>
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


