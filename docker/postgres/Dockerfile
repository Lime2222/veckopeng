# Officiella postgres:16-alpine har gosu byggd med gammal Go (ett 30-tal CVE:er i
# Trivy). Samma gosu-version, byggd med aktuell Go.
FROM golang:1.27-alpine AS gosu
RUN apk add --no-cache git \
    && git clone --depth 1 --branch 1.19 https://github.com/tianon/gosu.git /src \
    && cd /src && rm -rf vendor \
    && go get github.com/moby/sys/user@v0.4.1 golang.org/x/sys@v0.44.0 \
    && go mod tidy \
    && CGO_ENABLED=0 go build -mod=mod -trimpath -ldflags '-s -w' -o /gosu .

FROM postgres:16-alpine
RUN apk upgrade --no-cache
COPY --from=gosu /gosu /usr/local/bin/gosu
