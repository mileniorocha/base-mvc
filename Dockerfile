FROM php:8.5-apache

# Extensões PHP necessárias (PDO MySQL) e utilitários para o Composer
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && docker-php-ext-install pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# PHP: usa o php.ini de produção + nossas regras de segurança
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php/seguranca.ini "$PHP_INI_DIR/conf.d/zz-seguranca.ini"

# Apache: mod_rewrite (URLs amigáveis), mod_headers (cabeçalhos de segurança),
# raiz em /public e regras de segurança
COPY docker/apache/seguranca.conf /etc/apache2/conf-available/seguranca.conf
RUN a2enmod rewrite headers \
    && a2enconf seguranca \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

# Gera o autoload se ainda não existir (útil quando o código é montado como volume)
CMD ["sh", "-c", "[ -f vendor/autoload.php ] || composer install --no-interaction; exec apache2-foreground"]
