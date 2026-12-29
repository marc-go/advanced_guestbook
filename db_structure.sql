CREATE TABLE IF NOT EXISTS "users" (
    "id"       INTEGER PRIMARY KEY AUTOINCREMENT,
    "username" TEXT NOT NULL UNIQUE,
    "password" TEXT NOT NULL,
    "owner"    INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS "entries" (
    "id"     INTEGER PRIMARY KEY AUTOINCREMENT,
    "name"   TEXT NOT NULL,
    "text"   TEXT NOT NULL,
    "date"   TEXT NOT NULL,
    "status" INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS "settings" (
    "id"           INTEGER PRIMARY KEY AUTOINCREMENT,
    "name"         TEXT NOT NULL,
    "value"        TEXT NOT NULL,
    "type"         TEXT,
    "display_name" TEXT
);

CREATE TABLE IF NOT EXISTS "rate_limits" (
    "id"              INTEGER PRIMARY KEY AUTOINCREMENT,
    "ip"              TEXT NOT NULL,
    "login_attempts"  INTEGER NOT NULL,
    "entry_attempts"  INTEGER NOT NULL
);

CREATE TABLE IF NOT EXISTS "rate_limit_meta" (
    "id"    INTEGER PRIMARY KEY AUTOINCREMENT,
    "key"   TEXT NOT NULL,
    "value" TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS "api_keys" (
    "id"    INTEGER PRIMARY KEY AUTOINCREMENT,
    "user"  INTEGER NOT NULL,
    "key"   TEXT NOT NULL UNIQUE
);

INSERT INTO rate_limit_meta (key, value) VALUES('last_clean_up', '1970-01-01');