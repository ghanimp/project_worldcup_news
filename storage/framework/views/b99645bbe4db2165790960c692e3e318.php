<nav class="w-full top-0 sticky z-50 bg-black border-b-2 border-outline-variant">
    <div class="px-4 md:px-margin-desktop py-4 max-w-container-max mx-auto">
        <div class="flex flex-wrap items-center justify-between">
            <!-- Logo -->
            <a href="/"
                class="font-display-26 text-headline-md text-primary uppercase tracking-tighter no-underline hover:text-tertiary transition-colors">
                WorldCup News
            </a>

            <!-- Menu Navigasi Desktop (rapat ke kiri) -->
            <div class="hidden md:flex items-center gap-4 ml-auto mr-4">
                <a href="/"
                    class="text-on-background font-label-bold hover:text-tertiary transition-colors <?php echo e(request()->is('/') ? 'text-tertiary border-b-2 border-tertiary pb-1' : ''); ?>">Beranda</a>
                <a href="/jadwal"
                    class="text-on-background font-label-bold hover:text-tertiary transition-colors <?php echo e(request()->is('jadwal') ? 'text-tertiary border-b-2 border-tertiary pb-1' : ''); ?>">Jadwal</a>
                <a href="/klasemen-public"
                    class="text-on-background font-label-bold hover:text-tertiary transition-colors <?php echo e(request()->is('klasemen-public') ? 'text-tertiary border-b-2 border-tertiary pb-1' : ''); ?>">Klasemen</a>
                <a href="/berita"
                    class="text-on-background font-label-bold hover:text-tertiary transition-colors <?php echo e(request()->is('berita') ? 'text-tertiary border-b-2 border-tertiary pb-1' : ''); ?>">Berita</a>
            </div>

            <!-- Ikon Person (Login) dan Hamburger (mobile) -->
            <div class="flex items-center gap-3">
                <a href="/login"
                    class="material-symbols-outlined text-primary p-1 hover:bg-surface-container-highest transition-all rounded-full">person</a>
                <button id="hamburger-button"
                    class="md:hidden material-symbols-outlined text-primary p-1 hover:bg-surface-container-highest transition-all rounded-full">menu</button>
            </div>
        </div>

        <!-- Mobile Menu (tersembunyi default) -->
        <div id="mobile-menu" class="hidden md:hidden mt-4 pt-2 border-t border-outline-variant flex flex-col gap-2">
            <a href="/"
                class="text-on-background font-label-bold py-2 px-2 rounded-lg <?php echo e(request()->is('/') ? 'bg-secondary-container text-on-secondary-container' : 'hover:bg-surface-container-high'); ?>">Beranda</a>
            <a href="/jadwal"
                class="text-on-background font-label-bold py-2 px-2 rounded-lg <?php echo e(request()->is('jadwal') ? 'bg-secondary-container text-on-secondary-container' : 'hover:bg-surface-container-high'); ?>">Jadwal</a>
            <a href="/klasemen-public"
                class="text-on-background font-label-bold py-2 px-2 rounded-lg <?php echo e(request()->is('klasemen-public') ? 'bg-secondary-container text-on-secondary-container' : 'hover:bg-surface-container-high'); ?>">Klasemen</a>
            <a href="/berita"
                class="text-on-background font-label-bold py-2 px-2 rounded-lg <?php echo e(request()->is('berita') ? 'bg-secondary-container text-on-secondary-container' : 'hover:bg-surface-container-high'); ?>">Berita</a>
        </div>
    </div>
</nav>

<script>
    const hamburger = document.getElementById('hamburger-button');
    const mobileMenu = document.getElementById('mobile-menu');
    if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }
</script><?php /**PATH C:\laragon\www\worldcup_news\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>