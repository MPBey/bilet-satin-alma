<nav>
    <?php
    $users = $db->prepare("SELECT * FROM `user` WHERE `id` = :id");
    $users->bindParam(":id", $_SESSION["user"], PDO::PARAM_STR);
    $users->execute();
    $account = $users->fetch(PDO::FETCH_ASSOC);
    ?>
    <div class="navbar-container">
        <!-- Logo -->
        <a href="index.php" class="navbar-logo">
            <span class="logo-icon">🚌</span>
            <span>BulBilet</span>
        </a>

        <!-- Hamburger Menu -->
        <div class="hamburger" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <!-- Nav Menu -->
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="index.php" class="nav-link">
                    <span>Anasayfa</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="result.php" class="nav-link">
                    <span>Bilet Ara</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <span>İletişim</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <span>SSS</span>
                </a>
            </li>
        </ul>

        <!-- Right Section -->
        <div class="nav-right">

            <!-- User Menu -->
            <div class="user-menu">
            <?php if($_SESSION["user"]) { ?>
                <!-- User Profile Dropdown -->
                <div class="user-profile" onclick="toggleDropdown()">
                    <div class="user-avatar">👤</div>
                    <span class="user-name">Ahmet</span>
                    <span class="dropdown-arrow">▼</span>
                </div>
            </div>
            <?php } else { ?>
                <a style="text-decoration: none; color: white;" href="login.php"><div class="user-profile">
                    <p>Giriş Yap</p>
                </div></a>
            <?php } ?>
        </div>
    </div>

    <!-- Dropdown Menu -->
    <ul class="dropdown-menu" id="dropdownMenu">
        <li>
            <a href="account.php" class="dropdown-item">
                <span>Hesabım</span>
            </a>
        </li>
        <?php
        if($account["role"]=="admin") {
        ?>
        <li>
            <a href="ch7JtxWdaCNf.php" class="dropdown-item">
                <span>Admin Paneli</span>
            </a>
        </li>
        <?php } elseif($account["role"]=="companyw") { ?>
        <li>
            <a href="company.php" class="dropdown-item">
                <span>Firma Paneli</span>
            </a>
        </li>
        <?php } else { ?>
        <li>
            <a href="account.php" class="dropdown-item">
                <span>Biletlerim</span>
            </a>
        </li>
        <?php } ?>
        <li>
            <a href="account.php" class="dropdown-item">
            <span>Bakiye: 
            <?php
            echo $account["balance"];
            ?> TL</span>
            </a>
        </li>
        <li>
            <a href="logout.php" class="dropdown-item logout">
                <span>Çıkış Yap</span>
            </a>
        </li>
    </ul>
</nav>

<script>
    //Toggle Mobile Menu
    function toggleMenu() {
        const navMenu = document.querySelector('.nav-menu');
        navMenu.classList.toggle('active');
    }

    //Toggle Dropdown Menu
    function toggleDropdown() {
        const dropdownMenu = document.getElementById('dropdownMenu');
        dropdownMenu.classList.toggle('active');
    }

    //Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdownMenu = document.getElementById('dropdownMenu');
        const userProfile = document.querySelector('.user-profile');
        
        if (!event.target.closest('.user-profile')) {
            dropdownMenu.classList.remove('active');
        }
    });

    //Close mobile menu when a link is clicked
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.remove('active');
        });
    });
</script>