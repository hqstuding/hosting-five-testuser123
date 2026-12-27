FROM node:22-alpine
WORKDIR /app
COPY server.js index.html styles.css ./
ENV NODE_ENV=production
EXPOSE 8080
CMD ["node", "server.js"]
