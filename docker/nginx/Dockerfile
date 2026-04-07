FROM nginx:1.27-alpine

ENV PROJECT_PATH=/app
ENV APP_PATH=$PROJECT_PATH/src
ENV PUBLIC_PATH=$APP_PATH/public

RUN mkdir -p $PUBLIC_PATH

COPY docker/nginx/conf/nginx.conf /etc/nginx/nginx.conf
COPY docker/nginx/conf/default.conf /etc/nginx/conf.d/default.conf
RUN chmod 644 /etc/nginx/nginx.conf
RUN chmod 644 /etc/nginx/conf.d/default.conf

WORKDIR $APP_PATH