<?php
/**
 * Footer Template
 * Closes HTML structure and includes necessary scripts
 */

if (!defined('APP_URL')) {
    die('Direct access not allowed');
}

$isArabic = $isArabic ?? (($lang ?? 'ar') === 'ar');

?>
</div><!-- Close main wrapper -->

<script>
    // Basic functionality
    console.log('Page loaded successfully');
</script>

</body>
</html>
