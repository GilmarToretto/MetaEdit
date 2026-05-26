<nav class="navbar sticky-top bg-white border-bottom p-2 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center position-relative">

        <div class="navbar-custom">
            <img src="../../assents/img/logo.png" alt="Simulados Escola+" height="35" class="img-fluid">
        </div>

        <div class="small text-muted fw-medium d-none d-lg-block">
            Sistema de Gestão de Simulados
        </div>

        <div class="d-flex align-items-center gap-3">
            <form id="searchForm" class="search-container d-flex align-items-center" action="/search" method="GET">
                <input type="search" name="q" id="searchInput" class="search-input" placeholder="Procurar..." aria-label="Pesquisar">
                <button type="submit" id="btnSearch" class="btn-icon-link border-0 bg-transparent p-0">
                    <i class="bi bi-search fs-5" id="searchIcon"></i>
                </button>
            </form>

            <div id="btnMenu" class="menu-toggle-btn">
                <i class="bi bi-list fs-3" id="menuIcon"></i>
            </div>
        </div>
    </div>

    <div id="dropdownMenu" class="menu-collapse shadow-lg">
        <ul class="list-unstyled m-0 p-3">
            <li><a href="." class="nav-link-custom"><i class="bi bi-house"></i> Início</a></li>
            <li><a href="?page=item" class="nav-link-custom"><i class="bi bi-file-earmark-text"></i> Meus Simulados</a></li>
            <li><a href="?page=perfil" class="nav-link-custom"><i class="bi bi-person"></i> Perfil</a></li>
            <li class="mt-2 border-top pt-2">
                <a href="../../app/controls/logout.php" class="nav-link-custom text-danger fw-bold"><i class="bi bi-box-arrow-right"></i> Sair</a>
            </li>
        </ul>
    </div>
</nav>