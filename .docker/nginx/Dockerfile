# Nginx phục vụ public/ và proxy PHP sang php-fpm (service "app").
# Mã nguồn được mount qua bind mount (xem docker-compose.yml).
FROM nginx:1.27-alpine

COPY default.conf /etc/nginx/conf.d/default.conf
