// Use a complete GET for coherent regions. Restore applied values on Back.
window.addEventListener('pageshow', () => {
  for (const form of document.querySelectorAll('.local-picker')) form.reset();
});
