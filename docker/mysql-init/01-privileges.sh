#!/bin/bash
(
    set -eu
    if [[ ! "${MYSQL_USER:-}" =~ ^[a-zA-Z0-9_]{1,32}$ ]]; then
        printf '%s\n' 'MYSQL_USER debe ser un identificador de hasta 32 caracteres.' >&2
        exit 1
    fi

    MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql --protocol=socket --user=root <<SQL
GRANT SELECT ON *.* TO '${MYSQL_USER}'@'%' WITH GRANT OPTION;
GRANT CREATE, ALTER, DROP, INDEX, REFERENCES, INSERT, UPDATE, DELETE ON *.* TO '${MYSQL_USER}'@'%';
GRANT CREATE USER ON *.* TO '${MYSQL_USER}'@'%';
SQL
)
