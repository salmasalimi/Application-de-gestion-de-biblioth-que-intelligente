<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Etudiant</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('etudiant.panel') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('etudiant.panel') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Tableau de bord</span>
        </a>
    </li>

     <!-- Nav Item - Rechercher un Livre -->
     <li class="nav-item {{ request()->routeIs('etudiant.rechercher') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('etudiant.rechercher') }}">
        <i class="fas fa-fw fa-search"></i>
        <span>Rechercher un livre</span>
    </a>
</li>



 <!-- Nav Item - Mes Emprunts -->
 <li class="nav-item {{ request()->routeIs('etudiant.emprunts') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('etudiant.emprunts') }}">
            <i class="fas fa-fw fa-book"></i>
            <span>Mes emprunts</span>
        </a>
    </li>
   
    <!-- Nav Item - Recommendation -->
    <li class="nav-item {{ request()->routeIs('etudiant.recommendation') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('etudiant.recommendation') }}">
            <i class="fa fa-star"></i>
            <span>Recommendation</span>
        </a>
    </li>
    
    <!-- Nav Item - Profil -->
    <li class="nav-item {{ request()->routeIs('profile') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('etudiant.profileEtud') }}">
            <i class="fas fa-fw fa-user"></i>
            <span>Mon profil</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

</ul>