#web/Dockerfile
FROM node:26 AS node-dev

ARG USER_ID=1001
ARG GROUP_ID=1001

COPY user_entry_point.sh /user_entry_point.sh
RUN chmod +x /user_entry_point.sh
RUN /user_entry_point.sh ${USER_ID} ${GROUP_ID}

WORKDIR /var/www/html

USER ${USER_ID}:${GROUP_ID}

FROM node:26 AS node-build
WORKDIR /var/www/html

COPY ./package-lock.json ./package.json /var/www/html/
RUN npm ci

COPY ./ /var/www/html
RUN npm run build

FROM node:26 AS node-prod

WORKDIR /var/www/html

COPY --from=node-build /var/www/html/.output ./.output

USER node

CMD ["node", ".output/server/index.mjs"]