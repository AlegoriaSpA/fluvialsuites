# Fluvial Suites

Web de alojamientos tipo Linktree, construida con React, TypeScript y Vite. Genera archivos estaticos compatibles con cPanel, sin necesitar Node.js en el servidor.

## Desarrollo

Requiere Node.js 22.12+ o 24+ y npm.

```sh
npm install
npm run dev
npm test
npm run build
npm run preview
```

## Configurar alojamientos

Editar `src/site.ts`: nombre, imagen y `airbnbUrl` de cada alojamiento. Mientras la URL sea `null`, el alojamiento aparece como pendiente y no se puede pulsar. Se admiten enlaces HTTPS de Airbnb y enlaces cortos `abnb.me`. Los enlaces externos se abren en otra pestana.

Los nombres e imagenes actuales son muestras, no representan alojamientos reales. Sustituirlos por datos y fotografias propios antes de publicar. Las imagenes de muestra se cargan desde Unsplash y las fuentes desde Google Fonts; ambos requieren conexion a esos servicios.

Para mostrar el logo oficial en la cabecera, anadirlo como `src/logo.png` con fondo transparente y sin margenes sobrantes. Si falta el archivo, se muestra la marca provisional.

## Publicar en cPanel

1. Ejecutar `npm ci`, `npm test` y `npm run build` en local.
2. Realizar una copia de seguridad del contenido actual del directorio de destino.
3. Subir **el contenido de `dist/`**, no la carpeta completa del proyecto, al document root del dominio indicado por cPanel (normalmente `public_html/`). Para una subcarpeta, subirlo a esa carpeta.
4. Verificar el certificado HTTPS, las imagenes, la version movil y cada enlace real de Airbnb en el dominio final.

La compilacion usa rutas relativas para admitir tanto la raiz como una subcarpeta. No necesita reglas de reescritura mientras sea una unica pagina sin router. No sobrescribir una web existente ni su `.htaccess` sin revisar antes el destino.

### Conexion y despliegues posteriores

No se ha configurado ni realizado ningun despliegue. Antes de conectarse hacen falta el dominio, document root, metodo disponible (preferiblemente SSH/SFTP), puerto y usuario. Si el proveedor no ofrece SSH/SFTP, se puede publicar manualmente desde el administrador de archivos de cPanel.

Las contrasenas, claves privadas y tokens no deben compartirse en el chat, guardarse en el repositorio ni incluirse en variables `VITE_*`, que son publicas. La autenticacion se configurara localmente mediante una clave SSH o el gestor de credenciales adecuado. Confirmar expresamente el destino y autorizar la primera publicacion antes de modificar produccion.

## Crecimiento

La pagina actual es el directorio de alojamientos. Se puede incorporar una pagina de inicio y rutas en React mas adelante sin rehacer esta base. Una plataforma con usuarios, pagos o datos privados necesita ademas un backend, base de datos y autenticacion de servidor; su tecnologia dependera de lo que soporte el hosting. Las claves de servicios nunca deben residir en el frontend.