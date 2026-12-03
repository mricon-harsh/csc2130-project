<?php
// includes/footer.php
// The bottom of every page: footer and JavaScript files.
// Optional: set $page_js = "file.js" before including to load a page-specific script.
?>
    </div> <!-- end .container -->
</main>

<footer class="site-footer">
    <p>&copy; 2026 NESTORA. All Rights Reserved.</p>
    <p>Find Your Space. Make It Home.</p>
</footer>

<!-- JavaScript shared by all pages -->
<script src="<?php echo $base; ?>js/main.js"></script>
<?php if (isset($page_js)) { ?>
<!-- JavaScript only for this page -->
<script src="<?php echo $base; ?>js/<?php echo $page_js; ?>"></script>
<?php } ?>
</body>
</html>
