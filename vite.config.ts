import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'
import Symfony from '@symfony/reprise/vite'

export default defineConfig({
    build: {
        rolldownOptions: {
            input: {
                app: './assets/scripts/app.ts',
            },
        },
    },
    plugins: [Symfony(), tailwindcss()],
})
