import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import UnoCSS from '@unocss/vite'

export default defineConfig({
  plugins: [
    UnoCSS(),
    laravel({
      input: ['resources/css/app.css', 'resources/js/uno.js'],
      refresh: true,
    }),
  ],
  server: {
    watch: {
      ignored: ['**/storage/framework/views/**'],
    },
  },
})
