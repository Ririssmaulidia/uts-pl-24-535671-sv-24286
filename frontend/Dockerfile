# syntax=docker/dockerfile:1

# ── Tahap 1: build (Node.js) ────────────────────────────────
FROM node:24-alpine@sha256:a34ab6d7f6f4813f4d0c5469d74685604b962fbdbf5793a7bc7b4998ecb867c8 AS build

WORKDIR /app

# Daftar dependensi dulu supaya cache "npm ci" awet.
COPY package.json package-lock.json ./
RUN npm ci

COPY . .

# Alamat API untuk hasil build. "/api" = path relatif; Nginx di tahap 2
# meneruskannya ke service "backend". Bukan rahasia (ikut tertanam di JS).
ARG VITE_API_URL=/api
ENV VITE_API_URL=$VITE_API_URL

RUN npm run build

# ── Tahap 2: menyajikan hasil build (Nginx) ─────────────────
# Image akhir hanya berisi Nginx + folder dist. TIDAK ada node_modules.
FROM nginxinc/nginx-unprivileged:1.28-alpine AS runtime
USER root
# hadolint ignore=DL3017,DL3018
RUN apk upgrade --no-cache \
    && apk del nginx-module-geoip nginx-module-image-filter nginx-module-njs nginx-module-xslt \
    && apk add --no-cache --upgrade nginx
USER nginx

COPY nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=build /app/dist /usr/share/nginx/html

EXPOSE 8080
