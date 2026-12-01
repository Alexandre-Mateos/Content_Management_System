#admin/Dockerfile
FROM node:26 AS node-admin

ARG USER_ID=1001
ARG GROUP_ID=1001

COPY user_entry_point.sh /user_entry_point.sh
RUN chmod +x /user_entry_point.sh
RUN /user_entry_point.sh ${USER_ID} ${GROUP_ID}

WORKDIR /var/www/html

USER ${USER_ID}:${GROUP_ID}
