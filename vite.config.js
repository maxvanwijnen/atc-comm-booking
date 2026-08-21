import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [react()],
  define: {
    'process.env.NODE_ENV': JSON.stringify('production')
  },
  build: {
    outDir: 'assets/js',
    emptyOutDir: false,
    lib: {
      entry: 'src/main.jsx',
      name: 'BookingRegisterForm',
      fileName: 'register-form',
      formats: ['iife']
    },
    rollupOptions: {
      output: {
        entryFileNames: 'register-form.js',
        chunkFileNames: 'register-form.js',
        assetFileNames: 'register-form.js'
      }
    }
  }
});
