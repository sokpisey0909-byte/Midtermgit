<nav  class="navbar navbar-expand-lg bg-body-tertiary" >
    <div class="container">
        <a class="navbar-brand" href="<?php echo $baseUrl ?>">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Auth
                    </a>
                    <ul class="dropdown-menu">
                        <?php if (empty($user)) { ?>
                            <li><a class="dropdown-item text-primary" href="<?php echo $baseUrl ?>?page=login">Login</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-success" href="<?php echo $baseUrl ?>?page=register">Register</a></li>
                        <?php } else { ?>
                            <li><a class="dropdown-item text-info" href="<?php echo $baseUrl ?>?page=profile">Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="<?php echo $baseUrl ?>?page=logout">Logout</a></li>
                        <?php } ?>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>


















<style>
    /* Navbar Background */
.navbar {
    background-color:  #02366f !important;
    padding: 12px 40px;
}

/* Navbar Brand */
.navbar-brand {
    color: #ffffff !important;
    font-weight: bold;
    font-size: 18px;
}

/* Navbar Links */
.navbar-nav .nav-link {
    color: #ffffff !important;
    margin-left: 15px;
}

/* Hover Effect */
.navbar-nav .nav-link:hover {
    opacity: 0.8;
}

</style>