FROM php:8.2-cli
RUN docker-php-ext-install mysqli
WORKDIR /app
COPY . .
EXPOSE 8000
CMD ["bash", "start.sh"]
