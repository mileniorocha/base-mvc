#!/bin/sh
# Compila o CSS do Tailwind e recompila sempre que algo mudar.
#
# Usamos "polling" (verificar a cada segundo) em vez do --watch do Tailwind,
# porque em volumes do Docker no Windows e no macOS o --watch não percebe as alterações.

ENTRADA=resources/css/app.css
SAIDA=public/assets/css/app.css
PASTAS="App/Views public/assets/js resources"
MARCADOR=/tmp/ultima-compilacao

compilar() {
    touch "$MARCADOR"
    tailwindcss -i "$ENTRADA" -o "$SAIDA" --minify
}

compilar
echo "Observando alterações em: $PASTAS"

while true; do
    sleep 1
    if [ -n "$(find $PASTAS -newer "$MARCADOR" 2>/dev/null | head -n 1)" ]; then
        compilar
    fi
done
