<div class="mobileBottomNav">
    <a href="./homePage.html" class="nav-item" data-tab="home">
        <img src="./asset/house-icon.png" alt="home">
        <span>home</span>
    </a>
    <div style="display: flex;flex-direction: column; align-items: center; color: #e8dbbc;">
        <div class="postWrapper">
            <button id="addPostButton" type="button" onclick="openPostModal()">+</button>
        </div>
        <br>
        <span style="transform: translatey(-120%);">Add Post</span>
    </div>
    <a onclick="openMobileAccountMenu(event)" class="nav-item" data-tab="accPage" style="cursor: pointer;">
        <img src="./asset/acc icon.png" alt="account" style="width: 30px; height: 30px;" >
        <span>account</span>
    </a>


    <!-- MINI ACCOUNT POPOVER (untuk mobile) -->
    <!-- Mobile Popover -->
    <div id="mobileAccountMenu" class="mobile-account-menu" style="display:none;">
        <a href="profileuser.php" class="mobile-account-item">👤 My Account</a>
        <a href="logout.php" class="mobile-account-item">🚪 Logout</a>
    </div>




</div>
<script>
    const currentPage = window.location.pathname.split("/").pop().replace(".html", "");
    document.querySelectorAll(".mobileBottomNav .nav-item").forEach(item => {
        if (item.getAttribute("data-tab") === currentPage) {
            item.classList.add("active");
        }
    });
</script>
