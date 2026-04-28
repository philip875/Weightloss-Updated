<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* ========== Variables ========== */
    :root {
        --header-height-desktop: 10vh;
        --header-height-mobile: 60px;
        --primary-color: #53C0CA;
        --transition-speed: 0.3s;
    }

    /* ========== Header Styles ========== */
    .site-header {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        transition: all var(--transition-speed) ease;
    }

    .navbar {
        min-height: var(--header-height-desktop);
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    /* ========== Mobile Menu Styles ========== */
    @media (max-width: 991.98px) {
        .navbar {
            min-height: var(--header-height-mobile);
        }

        .mobile-menu {
            width: 300px;
            height: 100vh;
            position: fixed;
            top: 0;
            right: -100%;
            transition: right var(--transition-speed) ease;
        }

        .mobile-menu.show {
            right: 0;
        }
    }
</style>
