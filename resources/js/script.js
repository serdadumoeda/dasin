document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const mainContent = document.querySelector('.main-content');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
            // Optional: Tambahkan overlay atau geser konten utama saat sidebar terbuka
            // Untuk contoh ini, kita hanya toggle kelas 'open' pada sidebar
        });
    }

    // Tutup sidebar jika diklik di luar area sidebar (opsional)
    document.addEventListener('click', function(event) {
        if (sidebar && sidebar.classList.contains('open')) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnToggler = sidebarToggle ? sidebarToggle.contains(event.target) : false;

            if (!isClickInsideSidebar && !isClickOnToggler) {
                sidebar.classList.remove('open');
            }
        }
    });
});