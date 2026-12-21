BEGIN;
CREATE TABLE users (
 id serial PRIMARY KEY, login varchar(32) NOT NULL UNIQUE CHECK(login=lower(login)),
 password_hash text NOT NULL, role text NOT NULL CHECK(role IN ('admin','technician','viewer')),
 active boolean NOT NULL DEFAULT true, epoch integer NOT NULL DEFAULT 0
);
CREATE TABLE login_failures(ip inet NOT NULL, at_time timestamptz DEFAULT now());
CREATE INDEX failure_ip ON login_failures(ip,at_time);
CREATE TABLE revision(id integer PRIMARY KEY CHECK(id=1),rev bigint NOT NULL DEFAULT 0);
INSERT INTO revision VALUES (1,0);
CREATE TABLE rooms(name varchar(160) PRIMARY KEY CHECK(btrim(name)<>''));
CREATE TABLE equipment_types(LIKE rooms INCLUDING ALL);
CREATE TABLE models(LIKE rooms INCLUDING ALL);
CREATE TABLE owners(LIKE rooms INCLUDING ALL);
INSERT INTO rooms VALUES ('Кабинет 12'),('Кабинет 7'),('Мастерская'),('Актовый зал');
INSERT INTO equipment_types VALUES ('Ноутбук'),('Проектор'),('МФУ'),('Монитор'),('Прочее');
INSERT INTO models VALUES ('Не указана'),('Lenovo IdeaPad 3'),('Epson EB-X06'),('HP LaserJet Pro');
INSERT INTO owners VALUES ('Не назначен');
CREATE TABLE equipment(
 id serial PRIMARY KEY, inv_number varchar(50) NOT NULL UNIQUE CHECK(btrim(inv_number)<>''),
 name varchar(160) NOT NULL CHECK(btrim(name)<>''), type varchar(160) NOT NULL REFERENCES equipment_types ON UPDATE CASCADE,
 model varchar(160) NOT NULL REFERENCES models ON UPDATE CASCADE,room varchar(160) NOT NULL REFERENCES rooms ON UPDATE CASCADE,
 owner varchar(160) NOT NULL REFERENCES owners ON UPDATE CASCADE,note varchar(800) NOT NULL DEFAULT '',
 retired timestamptz, reason varchar(800) NOT NULL DEFAULT '',CHECK(retired IS NULL OR btrim(reason)<>'')
);
CREATE UNIQUE INDEX equipment_inv_clean ON equipment(lower(btrim(inv_number)));
CREATE INDEX equipment_name ON equipment(lower(name));
CREATE TABLE movements(
 id serial PRIMARY KEY, eid integer NOT NULL REFERENCES equipment, person varchar(160) NOT NULL CHECK(btrim(person)<>''),
 issued_at timestamptz NOT NULL DEFAULT now(),due date NOT NULL, returned_at timestamptz,
 note varchar(800) NOT NULL DEFAULT '',back varchar(800) NOT NULL DEFAULT '',CHECK(returned_at IS NULL OR returned_at>=issued_at)
);
CREATE UNIQUE INDEX one_active_loan ON movements(eid) WHERE returned_at IS NULL;
CREATE INDEX movement_history ON movements(eid,issued_at);
CREATE TABLE service(id serial PRIMARY KEY,eid integer NOT NULL REFERENCES equipment,login text NOT NULL,
 date timestamptz NOT NULL DEFAULT now(),kind varchar(160) NOT NULL,note varchar(800) NOT NULL);
CREATE TABLE audit_log(id bigserial PRIMARY KEY,login text NOT NULL,date timestamptz NOT NULL DEFAULT now(),event text NOT NULL, detail text NOT NULL);
COMMIT;
