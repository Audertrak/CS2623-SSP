<?php
declare(strict_types=1);

$year = (new DateTimeImmutable(
    'now',
    new DateTimeZone('America/Chicago')
))->format('Y');
?>
  </main>
  <footer>
    <p>Copyright <?php echo htmlspecialchars($year, ENT_QUOTES, 'UTF-8'); ?> CS2623 Server-Side Programming.</p>
  </footer>
</body>
</html>
