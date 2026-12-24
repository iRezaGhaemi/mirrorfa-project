/** Rebuild: npx tailwindcss@3.4.17 -c tailwind.config.js -i admin/tailwind-src.css -o admin/tailwind.css --minify */
module.exports = {
  content: ['./admin/pages.php', './admin/admin.js'],
  theme: {
    extend: {
      boxShadow: {
        card: '0 1px 2px rgba(15,23,42,.05), 0 1px 3px rgba(15,23,42,.04)',
        cardhover: '0 8px 24px rgba(79,70,229,.16)',
      },
    },
  },
  plugins: [],
};
