<!--Start of Tawk.to Script-->
<script type="text/javascript">
    var Tawk_API = Tawk_API || {},
        Tawk_LoadStart = new Date();
    (function() {
        var s1 = document.createElement("script"),
            s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/6ab58264345f80344add99c7/1k3aget8s';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();
</script>
<!--End of Tawk.to Script-->

<script>
    window.Tawk_API = window.Tawk_API || {};

    window.Tawk_API.onLoad = function() {
        console.log('Tawk.to loaded');
    };
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
<script src="assets/js/main.js?v=<?= (string) filemtime(__DIR__ . '/../assets/js/main.js') ?>">
</script>
<script src="assets/js/custom.js">
</script>
<?php if (($pageName ?? '') === 'trademark-search'): ?>
    <script src="assets/js/trademark-search.js?v=20261203-search-v1">
    </script>
<?php endif; ?>