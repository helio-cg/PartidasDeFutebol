#!/usr/bin/env bash
#
# Configura o Supervisor para os workers de fila e o scheduler do Laravel.
#
# Uso (produção):
#   sudo bash deploy/supervisor/setup.sh
#
# Personalizando:
#   sudo APP_USER=www-data QUEUES=default,emails WORKERS=4 bash deploy/supervisor/setup.sh
#   sudo PHP_BIN=/usr/bin/php8.3 bash deploy/supervisor/setup.sh
#   sudo SUPERVISOR_CONF_DIR=/etc/supervisord.d bash deploy/supervisor/setup.sh
#
# Apenas visualizar o arquivo gerado, sem instalar:
#   bash deploy/supervisor/setup.sh --dry-run
#
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
APP_DIR="${APP_DIR:-$(cd "${SCRIPT_DIR}/../.." && pwd)}"
PHP_BIN="${PHP_BIN:-php}"
APP_USER="${APP_USER:-stmip-jogo}"
QUEUES="${QUEUES:-default}"
WORKERS="${WORKERS:-2}"
SUPERVISOR_CONF_DIR="${SUPERVISOR_CONF_DIR:-/etc/supervisor/conf.d}"
DRY_RUN=0

if [[ "${1:-}" == "--dry-run" ]]; then
    DRY_RUN=1
fi

if [[ ! -f "${APP_DIR}/artisan" ]]; then
    echo "Erro: não encontrei o arquivo artisan em ${APP_DIR}." >&2
    echo "Defina APP_DIR=/caminho/do/projeto e tente novamente." >&2
    exit 1
fi

if [[ "${APP_DIR}" == *" "* || "${APP_DIR}" == *"%"* ]]; then
    echo "Erro: o caminho do projeto não pode conter espaços ou o caractere %." >&2
    echo "Caminho atual: ${APP_DIR}" >&2
    exit 1
fi

if ! command -v "${PHP_BIN}" >/dev/null 2>&1; then
    echo "Erro: PHP não encontrado (${PHP_BIN})." >&2
    echo "Defina PHP_BIN=/caminho/para/php e tente novamente." >&2
    exit 1
fi

PHP_BIN="$(command -v "${PHP_BIN}")"

if ! id "${APP_USER}" >/dev/null 2>&1; then
    APP_USER="${SUDO_USER:-$(stat -c '%U' "${APP_DIR}")}"
fi

if ! id "${APP_USER}" >/dev/null 2>&1; then
    echo "Erro: usuário do sistema inválido (${APP_USER})." >&2
    echo "Defina APP_USER=www-data (ou o usuário correto) e tente novamente." >&2
    exit 1
fi

if [[ "${APP_USER}" == "root" ]]; then
    echo "Aviso: executar os workers como root não é recomendado." >&2
    echo "Defina APP_USER=www-data (ou o usuário da aplicação)." >&2
fi

if ! [[ "${WORKERS}" =~ ^[1-9][0-9]*$ ]]; then
    echo "Erro: WORKERS deve ser um número inteiro maior que zero." >&2
    exit 1
fi

if [[ "${QUEUES}" == *" "* ]]; then
    echo "Erro: QUEUES não pode conter espaços. Use vírgulas: default,emails." >&2
    exit 1
fi

PROGRAM="${PROGRAM:-$(basename "${APP_DIR}" | tr '[:upper:]' '[:lower:]' | sed -E 's/[^a-z0-9]+/-/g; s/^-+//; s/-+$//')}"
PROGRAM="${PROGRAM:-laravel}"

CONF_FILE="${SUPERVISOR_CONF_DIR}/${PROGRAM}.conf"
LOG_DIR="${APP_DIR}/storage/logs"

if [[ "${DRY_RUN}" -eq 0 ]]; then
    if [[ "${EUID}" -ne 0 ]]; then
        echo "Erro: execute com sudo para gravar em ${SUPERVISOR_CONF_DIR}." >&2
        echo "  sudo bash ${BASH_SOURCE[0]}" >&2
        exit 1
    fi

    if ! command -v supervisorctl >/dev/null 2>&1; then
        echo "Erro: Supervisor não encontrado (supervisorctl)." >&2
        echo "Instale o Supervisor e tente novamente (ex.: apt install supervisor)." >&2
        exit 1
    fi

    if [[ ! -d "${SUPERVISOR_CONF_DIR}" ]]; then
        echo "Erro: diretório de configuração do Supervisor não existe: ${SUPERVISOR_CONF_DIR}." >&2
        exit 1
    fi

    if ! supervisorctl status >/dev/null 2>&1; then
        echo "Erro: o Supervisor não está em execução." >&2
        echo "Inicie com: sudo systemctl start supervisor" >&2
        exit 1
    fi

    install -d -m 775 -o "${APP_USER}" "${LOG_DIR}"
    touch "${LOG_DIR}/worker.log" "${LOG_DIR}/scheduler.log"
    chown "${APP_USER}" "${LOG_DIR}/worker.log" "${LOG_DIR}/scheduler.log"

    if command -v runuser >/dev/null 2>&1; then
        if ! runuser -u "${APP_USER}" -- test -r "${APP_DIR}/.env" 2>/dev/null; then
            echo "Aviso: ${APP_USER} não consegue ler ${APP_DIR}/.env. Os workers podem falhar." >&2
        fi

        if ! runuser -u "${APP_USER}" -- test -w "${APP_DIR}/storage" 2>/dev/null; then
            echo "Aviso: ${APP_USER} não consegue escrever em ${APP_DIR}/storage." >&2
        fi
    fi

    if [[ -f "${APP_DIR}/.env" ]] && grep -qE '^QUEUE_CONNECTION=sync$' "${APP_DIR}/.env"; then
        echo "Aviso: QUEUE_CONNECTION=sync em .env. Nenhum job será processado em segundo plano." >&2
    fi
fi

read -r -d '' CONFIG <<EOF || true
; Gerado por deploy/supervisor/setup.sh
; Projeto: ${APP_DIR}

[program:${PROGRAM}-worker]
process_name=%(program_name)s_%(process_num)02d
command=${PHP_BIN} ${APP_DIR}/artisan queue:work --queue=${QUEUES} --sleep=3 --tries=3 --timeout=90 --max-time=3600 --no-interaction
directory=${APP_DIR}
user=${APP_USER}
autostart=true
autorestart=true
numprocs=${WORKERS}
redirect_stderr=true
stdout_logfile=${LOG_DIR}/worker.log
stdout_logfile_maxbytes=20MB
stdout_logfile_backups=5
stopasgroup=true
killasgroup=true
stopwaitsecs=3600

[program:${PROGRAM}-scheduler]
process_name=%(program_name)s
command=${PHP_BIN} ${APP_DIR}/artisan schedule:work --verbose --no-interaction
directory=${APP_DIR}
user=${APP_USER}
autostart=true
autorestart=true
redirect_stderr=true
stdout_logfile=${LOG_DIR}/scheduler.log
stdout_logfile_maxbytes=20MB
stdout_logfile_backups=5
stopasgroup=true
killasgroup=true
stopwaitsecs=120
EOF

if [[ "${DRY_RUN}" -eq 1 ]]; then
    printf '%s\n' "${CONFIG}"
    exit 0
fi

printf '%s\n' "${CONFIG}" > "${CONF_FILE}"

supervisorctl reread
supervisorctl update

sleep 1

if ! supervisorctl status "${PROGRAM}-worker:*" "${PROGRAM}-scheduler"; then
    supervisorctl status | grep "^${PROGRAM}-" || true
fi

echo
echo "Supervisor configurado com sucesso."
echo "  Arquivo:    ${CONF_FILE}"
echo "  Workers:    ${PROGRAM}-worker (${WORKERS}x, filas: ${QUEUES})"
echo "  Scheduler:  ${PROGRAM}-scheduler"
echo "  Logs:       ${LOG_DIR}/worker.log e ${LOG_DIR}/scheduler.log"
echo
echo "Comandos úteis:"
echo "  supervisorctl status ${PROGRAM}-*"
echo "  supervisorctl restart ${PROGRAM}-worker:*"
echo "  supervisorctl restart ${PROGRAM}-scheduler"
echo "  tail -f ${LOG_DIR}/worker.log"
echo
echo "Garanta que o Supervisor inicia com o sistema: sudo systemctl enable supervisor"
