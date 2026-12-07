# Usa una imagen ligera de Node.js
FROM node:20-alpine AS builder

WORKDIR /app

# Copia todos los archivos de configuración y package.json
COPY src/package.json src/package-lock.json ./
COPY src/postcss.config.js ./
COPY src/tailwind.config.js ./
COPY src/vite.config.js ./

# Instala dependencias
RUN npm install

# Copia el resto del código fuente (después de instalar dependencias)
COPY src/ .

# Asegurar permisos de ejecución para todos los binarios en node_modules
RUN chmod -R +x node_modules/.bin

# El Dockerfile solo se encarga de preparar la imagen y ejecutar la instalación de dependencias
