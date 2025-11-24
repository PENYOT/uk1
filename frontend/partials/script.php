  <!-- Vendor JS Files -->
  <script src="../PhotoFolio-1.0.0/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../PhotoFolio-1.0.0/assets/vendor/php-email-form/validate.js"></script>
  <script src="../PhotoFolio-1.0.0/assets/vendor/aos/aos.js"></script>
  <script src="../PhotoFolio-1.0.0/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../PhotoFolio-1.0.0/assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Navbar Dropdown Fix -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Initialize Bootstrap dropdowns
      var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
      var dropdownList = dropdownElementList.map(function(dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl, {
          autoClose: true,
          offset: [0, 2]
        })
      });

      // Ensure dropdowns work on click
      document.querySelectorAll('.dropdown-toggle').forEach(function(toggle) {
        toggle.addEventListener('click', function(e) {
          e.preventDefault();
          var dropdown = bootstrap.Dropdown.getOrCreateInstance(this);
          dropdown.toggle();
        });
      });
    });
  </script>


  </body>

  </html>