# Usa una imagen oficial de PHP que ya tenga MySQLi
FROM php:8.2-apache

# Instalar extensiones necesarias
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copiar el contenido del proyecto
COPY . /var/www/html/

# Establecer el directorio de trabajo
WORKDIR /var/www/html/

# Exponer el puerto (Railway usa variable $PORT)
EXPOSE 8080

# Ejecutar el servidor PHP embebido
CMD ["php", "-S", "0.0.0.0:8080"]
