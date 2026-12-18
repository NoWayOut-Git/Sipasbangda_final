</div>
</main>

<script>
function toggleSidebarSubmenu(menuId, caretId) {
    const el = document.getElementById(menuId);
    const caret = document.getElementById(caretId);
    if (!el) return;
    if (el.style.display === 'none' || el.style.display === '') {
        el.style.display = 'flex';
        if (caret) caret.textContent = '▼';
    } else {
        el.style.display = 'none';
        if (caret) caret.textContent = '▶';
    }
}
</script>
<script src="<?= base_url('assets/searchable-select.js') ?>"></script>
<script>
function closeMobileSidebar() {
    document.body.classList.remove('sidebar-mobile-open');
}

function toggleAppSidebar() {
    if (window.innerWidth <= 900) {
        document.body.classList.toggle('sidebar-mobile-open');
        return;
    }
    const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
    try {
        localStorage.setItem('sipas_sidebar_collapsed', isCollapsed ? '1' : '0');
    } catch (e) {}
}

function toggleSidebarSubmenu(menuId, caretId) {
    const menu = document.getElementById(menuId);
    const caret = document.getElementById(caretId);
    if (!menu) return;
    const isOpen = menu.style.display === 'flex';
    menu.style.display = isOpen ? 'none' : 'flex';
    if (caret) {
        caret.textContent = isOpen ? '▶' : '▼';
    }
}

window.addEventListener('resize', function() {
    if (window.innerWidth > 900) {
        document.body.classList.remove('sidebar-mobile-open');
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeMobileSidebar();
    }
});
</script>
</body>

</html>