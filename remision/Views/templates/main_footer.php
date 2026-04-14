    </main>

    <footer class="text-center py-4 mt-5 text-muted border-top">
        <div class="container">
            <p class="mb-1">
                <strong>Municipio de Envigado</strong> - Secretaría de Salud
            </p>
            <p class="small">&copy; <?= date('Y') ?> - Sistema de Remisiones</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(function(alert) {
                var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>
