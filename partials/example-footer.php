<?php use function Cornerstone\escape; ?>
    <footer class="example-footer">
        <p>The same footer, wherever you include it.</p>
        <p>Built with <a href="<?= escape($site->url('/')) ?>">PHP Cornerstone</a>, by <a href="https://madlab.com/">MadLab</a>.</p>
    </footer>
</main>
</body>
</html>
