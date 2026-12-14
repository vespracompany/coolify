import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [react()],
  server: {
    port: 5174,
    proxy: {
      '/api': {
        target: process.env.VESPRA_COOLIFY_URL ?? 'http://localhost:8000',
        changeOrigin: true,
      },
    },
  },
});
