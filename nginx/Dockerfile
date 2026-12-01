#nginx/Dockerfile
FROM node:26 AS admin-build
WORKDIR /var/www/html

COPY --from=admin package.json package-lock.json ./
RUN npm ci

COPY --from=admin . ./
RUN npm run generate

FROM nginx:alpine AS nginx

COPY --from=php-prod /var/www/html/public /var/www/html/public
COPY --from=admin-build /var/www/html/.output/public /var/www/admin
COPY nginx.conf /etc/nginx/conf.d/default.conf