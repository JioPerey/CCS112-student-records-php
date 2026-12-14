      </main>

      <footer class="app-footer">
        <div class="footer-main">
          <div class="footer-brand">
            <a class="brand" href="index.php">
              <span class="brand-mark"><?php renderIcon('book'); ?></span>
              <span class="brand-name">rollbook</span>
            </a>
            <p class="footer-tagline">A simple class roll that keeps every student record in one place.</p>
          </div>

          <nav class="footer-columns" aria-label="Footer">
            <div class="footer-column">
              <p class="footer-heading">Records</p>
              <a class="footer-link" href="index.php">Students</a>
              <a class="footer-link" href="create.php">New Student</a>
            </div>
            <div class="footer-column">
              <p class="footer-heading">Project</p>
              <span class="footer-text">CCS112 Laboratory 2</span>
              <span class="footer-text">Group 13, 3IT-C</span>
            </div>
            <div class="footer-column">
              <p class="footer-heading">Team</p>
              <span class="footer-text">Jio Perey</span>
              <span class="footer-text">Raymarc Pasague</span>
              <span class="footer-text">Jillian Tabanganay</span>
            </div>
          </nav>
        </div>

        <div class="footer-bottom">
          <p>&copy; <?= escapeOutput(date('Y')) ?> Rollbook. College of Computing Studies, University of Cabuyao.</p>
          <p class="footer-status">
            <span class="status-dot"></span>
            <span>Connected to student_records_db</span>
          </p>
        </div>
      </footer>
    </div>
  </div>

  <script src="assets/js/date-picker.js"></script>
  <script src="assets/js/app.js"></script>
</body>
</html>
