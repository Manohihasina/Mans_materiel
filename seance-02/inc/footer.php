<footer class="container mt-5 py-3 border-top text-center text-muted small">
    <p class="mb-0">
        © 2026 ITUniversity
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const btn = document.getElementById('themeToggle');

    btn.addEventListener('click', () => {
        const html = document.documentElement;
        const dark = html.getAttribute('data-bs-theme') === 'dark';

        html.setAttribute('data-bs-theme', dark ? 'light' : 'dark');

        btn.textContent = dark ? '🌙 Mode sombre' : '☀️ Mode clair';
    });
</script>

</body>
</html>