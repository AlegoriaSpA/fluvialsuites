import { fileURLToPath } from 'node:url';
import { defineConfig, type Connect } from 'vite';
import react from '@vitejs/plugin-react';

const redirectEnlaces: Connect.NextHandleFunction = (request, response, next) => {
  const suffix = request.url?.match(/^\/enlaces(\?.*)?$/);
  if (!suffix) return next();
  response.writeHead(308, { Location: `/enlaces/${suffix[1] ?? ''}` });
  response.end();
};

export default defineConfig({
  plugins: [react(), {
    name: 'enlaces-directory-redirect',
    configureServer(server) {
      server.middlewares.use(redirectEnlaces);
    },
    configurePreviewServer(server) {
      server.middlewares.use(redirectEnlaces);
    },
  }],
  base: './',
  appType: 'mpa',
  build: {
    rollupOptions: {
      input: fileURLToPath(new URL('./enlaces/index.html', import.meta.url)),
    },
  },
});