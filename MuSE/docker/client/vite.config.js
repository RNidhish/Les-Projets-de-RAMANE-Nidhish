import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
  plugins: [react()],
  server: {
    host: '0.0.0.0', // Obligatoire pour Docker
    port: 3000,
    strictPort: true,
  },
  // Force Vite à considérer que tout ce qui n'est pas un fichier est l'index.html
  appType: 'spa', 
})