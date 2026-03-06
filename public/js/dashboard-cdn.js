document.addEventListener('DOMContentLoaded', function() {
    const userBtn = document.getElementById('userDropdownBtn');
    const userMenu = document.getElementById('userDropdownMenu');

    if (!userBtn || !userMenu) return;

    userBtn.addEventListener('click', function(event) {
        userMenu.classList.toggle('hidden');
        const expanded = !userBtn.classList.contains('hidden');
        userBtn.setAttribute('aria-expanded', expanded);
    });
});