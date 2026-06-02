FROM node:24-alpine
WORKDIR /app

# Instala dependencias primero para aprovechar la cache de capas
COPY package*.json ./
RUN npm install

# Copia el resto del proyecto
COPY . .

EXPOSE 5173

# --host expone el dev server fuera del contenedor (necesario en Docker)
CMD ["npm", "run", "dev", "--", "--host"]
