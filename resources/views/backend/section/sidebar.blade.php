<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{asset('backend/assets/images/logo-icon.png')}}" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">Admin</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i></div>
    </div>

    <!-- Navigation -->
    <ul class="metismenu" id="menu">

        <!-- Tableau de bord -->
        <li class="{{ setSidebar(['admin.dashboard']) }}">
            <a href="{{route('admin.dashboard')}}">
                <div class="parent-icon"><i class='bx bxs-dashboard'></i></div>
                <div class="menu-title">Tableau de bord</div>
            </a>
        </li>

        <!-- Catégories -->
        <li class="{{ setSidebar(['admin.category*', 'admin.subcategory*']) }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-folder"></i></div>
                <div class="menu-title">Gérer les catégories</div>
            </a>
            <ul>
                <li class="{{ setSidebar(['admin.category*']) }}">
                    <a href="{{route('admin.category.index')}}"><i class='bx bx-radio-circle'></i>Toutes les catégories</a>
                </li>
                <li class="{{ setSidebar(['admin.subcategory*']) }}">
                    <a href="{{route('admin.subcategory.index')}}"><i class='bx bx-radio-circle'></i>Toutes les sous-catégories</a>
                </li>
            </ul>
        </li>

        <!-- Instructeurs -->
        <li class="{{ setSidebar(['admin.instructor.index', 'admin.instructor.active']) }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-user-voice"></i></div>
                <div class="menu-title">Gérer les instructeurs</div>
            </a>
            <ul>
                <li class="{{ setSidebar(['admin.instructor.index']) }}">
                    <a href="{{route('admin.instructor.index')}}"><i class='bx bx-radio-circle'></i>Tous les instructeurs</a>
                </li>
                <li class="{{ setSidebar(['admin.instructor.active']) }}">
                    <a href="{{route('admin.instructor.active')}}"><i class='bx bx-radio-circle'></i>Instructeurs actifs</a>
                </li>
            </ul>
        </li>

        <!-- Cours -->
        <li class="{{ setSidebar(['admin.course*']) }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-book-open"></i></div>
                <div class="menu-title">Gérer les cours</div>
            </a>
            <ul>
                <li class="{{ setSidebar(['admin.course*']) }}">
                    <a href="{{route('admin.course.index')}}"><i class='bx bx-radio-circle'></i>Tous les cours</a>
                </li>
            </ul>
        </li>

        <!-- Commandes -->
        <li class="{{ setSidebar(['admin.order*']) }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-cart"></i></div>
                <div class="menu-title">Gérer les commandes</div>
            </a>
            <ul>
                <li class="{{ setSidebar(['admin.order*']) }}">
                    <a href="{{route('admin.order.index')}}"><i class='bx bx-radio-circle'></i>Toutes les commandes</a>
                </li>
            </ul>
        </li>

        <!-- Paramètres de l'application -->
        <li class="{{ setSidebar(['admin.slider*', 'admin.info*', 'admin.partner*', 'admin.subscriber*', 'admin.site-setting*', 'admin.page-setting*']) }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-cog"></i></div>
                <div class="menu-title">Paramètres de l’application</div>
            </a>
            <ul>
                <li class="{{ setSidebar(['admin.slider*']) }}">
                    <a href="{{route('admin.slider.index')}}"><i class='bx bx-radio-circle'></i>Gérer les sliders</a>
                </li>
                <li class="{{ setSidebar(['admin.info*']) }}">
                    <a href="{{route('admin.info.index')}}"><i class='bx bx-radio-circle'></i>Gérer les infos</a>
                </li>
                <li class="{{ setSidebar(['admin.partner*']) }}">
                    <a href="{{route('admin.partner.index')}}"><i class='bx bx-radio-circle'></i>Gérer les partenaires</a>
                </li>
                <li class="{{ setSidebar(['admin.site-setting*']) }}">
                    <a href="{{route('admin.site-setting.index')}}"><i class='bx bx-radio-circle'></i>Paramètres du site</a>
                </li>
            </ul>
        </li>

        <!-- Paramètres de configuration -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-wrench"></i></div>
                <div class="menu-title">Paramètres de configuration</div>
            </a>
            <ul>
                <li>
                    <a href="{{route('admin.mailSetting')}}"><i class='bx bx-radio-circle'></i>Paramètres mail</a>
                </li>
                <li>
                    <a href="{{route('admin.stripeSetting')}}"><i class='bx bx-radio-circle'></i>Paramètres Stripe</a>
                </li>
                <li>
                    <a href="{{route('admin.googleSetting ')}}"><i class='bx bx-radio-circle'></i>Paramètres Google</a>
                </li>
            </ul>
        </li>

    </ul>
    <!-- End navigation -->
</div>
