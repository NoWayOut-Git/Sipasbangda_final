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
</body>
</html>