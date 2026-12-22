// Loaded before paint so the chosen theme never flashes.
(() => {
  const root = document.documentElement;
  const saved = localStorage.getItem('theme');
  root.classList.add('js');
  root.classList.toggle('dark', saved ? saved === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches);
})();
