<template>
    <nav class="navbar navbar-expand-lg app-navbar shadow-sm" style="padding-left: 15px;">
    <button class="btn btn-outline-light me-2" @click="$emit('toggle')">
      ☰
    </button>
    <div class="container-fluid px-4">

        <!-- BRAND -->
        <div class="d-flex align-items-center gap-2 ml-5">
            <i class="fa-solid fa-clapperboard brand-icon"></i>
            <div>
                <div class="brand-title">TMDB Dashboard</div>
                <small class="brand-subtitle">Movie Analytics</small>
            </div>
        </div>

        <!-- RIGHT MENU -->
        <div class="ms-auto d-flex align-items-center gap-3">

        <!-- SEARCH -->

        <!-- NOTIFICATION -->
        

        <!-- USER -->
        <div class="dropdown">
            <img src="https://i.pravatar.cc/32" class="avatar" />
            <span class="fw-semibold">&emsp;Laras</span>
        </div>
        </div>
    </div>
    </nav>
</template>
<style>

    .app-navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1050; /* di atas sidebar */
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        color: #fff;
        height: 64px;
    }


    .brand-icon {
        font-size: 1.6rem;
        color: #ffc107;
    }

    .brand-title {
        font-weight: 700;
        font-size: 1.05rem;
        line-height: 1;
    }

    .brand-subtitle {
        font-size: 0.75rem;
        opacity: 0.8;
    }

    /* SEARCH */
    .navbar-search {
        position: relative;
    }

    .navbar-search input {
        border: none;
        border-radius: 20px;
        padding: 6px 32px 6px 28px;
        font-size: 0.85rem;
    }

    .navbar-search i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.8rem;
        color: #666;
    }

    /* ICON BUTTON */
    .icon-btn {
        background: rgba(255,255,255,0.15);
        border: none;
        color: #fff;
        border-radius: 50%;
        width: 36px;
        height: 36px;
    }

    .icon-btn:hover {
        background: rgba(255,255,255,0.3);
    }

    /* USER */
    .avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
    }
</style>
