import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'
import Symfony from '@symfony/reprise/vite'

export default defineConfig({
    build: {
        // Si ta version de Vite le refuse, place `input` directement au niveau de `build`
        rolldownOptions: {
            input: {
                app: './assets/app.ts',
            },
        },
    },
    plugins: [Symfony(), tailwindcss()],
})
