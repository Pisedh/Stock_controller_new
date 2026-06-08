import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite'

// https://vitejs.dev/config/
export default defineConfig({
  plugins: [ tailwindcss(),vue()],
  server: {
    port: 5173,
    // Optional: proxy API calls to avoid CORS during dev
    // Uncomment if you prefer proxy over direct calls:
    proxy: {
      '/api': {
        target: 'http://localhost:8000',
        changeOrigin: true,
      },
    },
  },
})
