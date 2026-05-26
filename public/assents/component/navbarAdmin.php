<nav class="navbar navbar-expand-lg bg-white shadow-sm py-2 mb-4 sticky-top adm-nav-slide">
    <div class="container">
        <a class="navbar-brand adm-brand fs-3" href=".">
            <img src="../../../assents/img/logo.png" alt="">
            <!-- Escola+ Admin -->
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#navAdminPrincipal">
            <i class="bi bi-list fs-2 text-azul"></i>
        </button>

        <div class="collapse navbar-collapse" id="navAdminPrincipal">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link adm-nav-item active" href="?page=gerarSimulado"><i class="bi bi-grid-fill me-1"></i>
                        Gerar Simulado</a>
                </li>
            </ul>

            <div class="d-flex align-items-center justify-content-center pt-3 pt-lg-0 border-lg-0">
                <span class="me-3 fw-bold text-muted small d-none d-lg-inline">Olá, Gestor!</span>

                <div class="dropdown adm-profile-dropdown">
                    <div class="adm-profile-circle shadow-sm" id="dropdownPerfil" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-person-gear fs-4 text-azul"></i>
                    </div>

                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow adm-dropdown-menu"
                        aria-labelledby="dropdownPerfil">
                        <li>
                            <a class="dropdown-item py-2" href="?page=">
                                <i class="bi bi-person-circle me-2 text-primary"></i> Perfil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="?page=">
                                <i class="bi bi-arrow-left-right me-2 text-warning"></i> Mudar Conta
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider opacity-50">
                        </li>
                        <li>
                            <a class="dropdown-item py-2 text-danger" href="../../controls/logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i> Sair
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>