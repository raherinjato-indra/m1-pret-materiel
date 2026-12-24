  <button type="button" id="theme-toggle" class="btn btn-primary rounded-pill shadow position-fixed bottom-0 end-0 m-3 z-3">Mode sombre</button>
  <footer class="border-top mt-5">
	<div class="container px-4 py-4 text-center">
		<p class="small text-secondary mb-0">© 2026 ITUniversity</p>
	</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('theme-toggle').addEventListener('click', (event) => {
	  const actuel = document.documentElement.getAttribute('data-bs-theme');
	  const suivant = actuel === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-bs-theme', suivant);
      event.currentTarget.textContent = suivant === 'dark' ? 'Mode clair' : 'Mode sombre';
    });
  </script>
  </body>
</html>
