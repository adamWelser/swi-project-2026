FROM node:20

WORKDIR /app

# Copy dependencies and install
COPY frontend/package*.json ./
RUN npm install

# Copy the rest of your frontend code
COPY frontend/ .

# Expose port used by dev server (e.g., Vite)
EXPOSE 3000

# Default command to run your dev server
CMD ["npm", "run", "dev"]
