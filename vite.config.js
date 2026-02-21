import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

// Dynamic import for @tailwindcss/vite to handle ESM
export default defineConfig(async () => {
  const { default: tailwindcss } = await import('@tailwindcss/vite');
  return {
    plugins: [
      laravel({
        input: ['resources/css/app.css', 'resources/js/app.js'],
        refresh: true,
      }),
      tailwindcss(),
    ],
  };
});
