  <link rel="preload" href="{{ asset('portfolio/fonts/manrope-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin />
  <script>
    (function (root) {
      if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
      root.classList.add("motion");
      // Content must never stay hidden if portfolio.js fails to load.
      setTimeout(function () {
        if (!window.portfolioReady) root.classList.remove("motion");
      }, 4000);
    })(document.documentElement);
  </script>
  <script src="{{ asset('portfolio/vendor/lenis-1.3.32.min.js') }}" defer></script>
