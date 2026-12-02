import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { fileURLToPath } from 'node:url';

// Builds straight into the WordPress theme. The theme reads dist/.vite/manifest.json.
const outDir = fileURLToPath(new URL('../wp-content/themes/ezywe-react/dist', import.meta.url));

export default defineConfig({
  plugins: [react()],
  base: './',
  build: {
    outDir,
    emptyOutDir: true,
    manifest: true,
    rollupOptions: { input: 'src/main.jsx' },
  },
  server: {
    port: 5173,
    cors: true,
    origin: 'http://localhost:5173',
  },
});
