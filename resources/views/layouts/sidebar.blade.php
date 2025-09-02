<div class="d-flex flex-column h-100">
    <div class="sidebar-header text-center mb-4">
        <a class="navbar-brand fw-bold fs-4 text-primary" href="#">Grain</a>
    </div>

    <ul class="nav flex-column nav-pills flex-grow-1">
        <li class="nav-item mb-2">
            <a class="nav-link active d-flex align-items-center" href="#">
                <i class="fas fa-chart-line me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center" href="#">
                <i class="fas fa-file-alt me-2"></i> Documentation
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center" href="#">
                <i class="fas fa-cogs me-2"></i> Settings
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center" href="#">
                <i class="fas fa-users me-2"></i> Members
            </a>
        </li>
        {{-- Example with dropdown/sub-menu --}}
        <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center collapsed" href="#sub-menu-users" data-bs-toggle="collapse" aria-expanded="false">
                <i class="fas fa-user-friends me-2"></i> Users <i class="fas fa-chevron-down ms-auto"></i>
            </a>
            <div class="collapse" id="sub-menu-users">
                <ul class="nav flex-column ps-3">
                    <li class="nav-item"><a class="nav-link py-1" href="#">All Users</a></li>
                    <li class="nav-item"><a class="nav-link py-1" href="#">Add New</a></li>
                </ul>
            </div>
        </li>
        {{-- Add more navigation items here --}}
    </ul>

    <div class="mt-auto text-center py-3 border-top">
        <small class="text-muted">&copy; {{ date('Y') }} Grain. All rights reserved.</small>
    </div>
</div>

{{-- Offcanvas for small screens --}}
<div class="offcanvas offcanvas-start bg-white" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title fw-bold text-primary" id="sidebarOffcanvasLabel">Grain</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nav flex-column nav-pills">
            <li class="nav-item mb-2">
                <a class="nav-link active d-flex align-items-center" href="#">
                    <i class="fas fa-chart-line me-2"></i> Dashboard
                </a>
            </li>
            {{-- Duplicate other navigation items here for offcanvas --}}
        </ul>
    </div>
</div>