-- Optional init script for Postgres
CREATE TABLE IF NOT EXISTS healthcheck (id SERIAL PRIMARY KEY, ok INT DEFAULT 1);
