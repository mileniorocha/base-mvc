# Tailwind CSS (executável standalone: não precisa de Node.js)
FROM debian:bookworm-slim

ARG TAILWIND_VERSION=v4.3.5
ARG TARGETARCH

# Checksums oficiais (sha256sums.txt da release). Ao trocar a versão, atualize-os.
ARG SHA256_X64=e47695cee3f0d90623a91f3939b08bdee610eb5ad99340adff9d4145b284d6cc
ARG SHA256_ARM64=ffcd0d21dbd7c605dc12743ff0c0b47debc963c86b399674084c1c8f2c96ecad

RUN apt-get update \
    && apt-get install -y --no-install-recommends curl ca-certificates \
    && rm -rf /var/lib/apt/lists/* \
    && case "$TARGETARCH" in \
         arm64) ARQ=arm64; SHA256="$SHA256_ARM64" ;; \
         *)     ARQ=x64;   SHA256="$SHA256_X64" ;; \
       esac \
    && curl -fsSL -o /usr/local/bin/tailwindcss \
       "https://github.com/tailwindlabs/tailwindcss/releases/download/${TAILWIND_VERSION}/tailwindcss-linux-${ARQ}" \
    && echo "${SHA256}  /usr/local/bin/tailwindcss" | sha256sum -c - \
    && chmod +x /usr/local/bin/tailwindcss

# Script que observa as Views e recompila o CSS
# (o sed remove quebras de linha do Windows, que impediriam o script de rodar)
COPY observar.sh /usr/local/bin/observar
RUN sed -i 's/\r$//' /usr/local/bin/observar && chmod +x /usr/local/bin/observar

WORKDIR /app

CMD ["observar"]
