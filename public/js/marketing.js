document.addEventListener('DOMContentLoaded', function () {
  // --- Mobile nav toggle ---
  var toggle = document.querySelector('.nav-toggle');
  var links = document.querySelector('.nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      var open = links.style.display === 'flex';
      links.style.display = open ? 'none' : 'flex';
      links.style.flexDirection = 'column';
      links.style.position = 'absolute';
      links.style.top = '64px';
      links.style.left = '0';
      links.style.right = '0';
      links.style.background = 'var(--ink-2)';
      links.style.padding = '20px 24px';
      links.style.borderBottom = '1px solid var(--border)';
    });
  }

  // --- Resolver hero animation ---
  var slugEl = document.querySelector('[data-resolver-slug]');
  if (!slugEl) return;

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var tenants = ['acme', 'northwind', 'umbrella', 'globex'];
  var i = 0;

  slugEl.textContent = tenants[0];

  if (reduceMotion) return;

  setInterval(function () {
    i = (i + 1) % tenants.length;
    slugEl.style.opacity = '0';
    setTimeout(function () {
      slugEl.textContent = tenants[i];
      slugEl.style.opacity = '1';
    }, 200);
  }, 2200);
});
