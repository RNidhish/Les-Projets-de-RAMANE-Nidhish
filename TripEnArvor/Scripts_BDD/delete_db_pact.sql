set schema 'pact';

/* --------------- FONCTION DE DELETE --------------- */

-- DELETE sur Table avis
CREATE OR REPLACE FUNCTION avis_delete() 
RETURNS trigger AS $$
BEGIN
  DELETE FROM _estliee     WHERE identifiant_A = OLD.identifiant_A;
  DELETE FROM _reponseAvis WHERE identifiant_A = OLD.identifiant_A;
  DELETE FROM _mettrePouce WHERE identifiant_A = OLD.identifiant_A;
  DELETE FROM _signale     WHERE identifiant_A = OLD.identifiant_A;
  RAISE NOTICE 'L''avis avec identifiant % a été supprimé.', OLD.identifiant_A;
  RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_avis_delete
BEFORE DELETE ON _avis
FOR EACH ROW
EXECUTE PROCEDURE avis_delete();


-- DELETE sur Table compteMembre
CREATE OR REPLACE FUNCTION anonymiser_avis() 
RETURNS TRIGGER AS $$
BEGIN
  DELETE FROM _mettrePouce WHERE identifiant_M = OLD.identifiant_M;
  UPDATE _avis
    SET auteur = (SELECT code_C FROM _compte WHERE nom_C = 'Anonyme' AND prenom_C = 'Anonyme' LIMIT 1)
    WHERE auteur = OLD.identifiant_M;
  RETURN OLD; 
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_compteMembre_delete
BEFORE DELETE ON _compteMembre 
FOR EACH ROW
EXECUTE PROCEDURE anonymiser_avis();


-- DELETE sur Table _illustre
CREATE OR REPLACE FUNCTION _illustre_delete() 
RETURNS trigger AS $$
BEGIN
  DELETE FROM _image WHERE urlimg = OLD.urlimg;
  RAISE NOTICE 'L''image % a été retiré.', OLD.urlimg;
  RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_illustre_delete
AFTER DELETE ON _illustre
FOR EACH ROW
EXECUTE PROCEDURE _illustre_delete();


-- DELETE sur Vue mettrePouce
CREATE OR REPLACE FUNCTION mettrePouce_delete() RETURNS TRIGGER AS $$
BEGIN
    DELETE FROM _mettrePouce 
      WHERE _mettrePouce.identifiant_A = OLD.identifiant_A AND _mettrePouce.identifiant_M = OLD.identifiant_M;
  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_mettrePouce_delete
INSTEAD OF DELETE ON mettrePouce
FOR EACH ROW
EXECUTE PROCEDURE mettrePouce_delete();

/*
-- DELETE sur la table _signale (table de l'association _offre et _image)
create or replace function _signale_delete() returns trigger as $$
BEGIN
    UPDATE _avis
      SET nbSignalement = nbSignalement-1;
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_signale_delete
AFTER DELETE
on _signale
for each row
execute procedure _signale_delete();
*/

-- DELETE sur Table TchatatorMessage
CREATE OR REPLACE FUNCTION _TchatatorMessage_delete()
RETURNS TRIGGER AS $$
BEGIN
    UPDATE _TchatatorMessage
    SET estSupprime = true
    WHERE identifiant_msg = OLD.identifiant_msg;
    RETURN NULL;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_TchatatorMessage_delete
BEFORE DELETE ON _TchatatorMessage
FOR EACH ROW
EXECUTE FUNCTION _TchatatorMessage_delete();

/* --------------- TEST DE DELETE --------------- */

start transaction;

SELECT * FROM _avis;
SELECT * FROM _compteMembre;
SELECT * FROM _image;
SELECT * FROM _illustre;
SELECT * FROM _reponseAvis;
SELECT * FROM _mettrePouce;
SELECT * FROM _TchatatorMessage;

DELETE FROM mettrePouce WHERE identifiant_A = 'AVIS-1' AND identifiant_M = 'COMPTE-1';
DELETE FROM _compteMembre WHERE identifiant_M = 'COMPTE-1';
DELETE FROM _avis WHERE identifiant_A = 'AVIS-2';
DELETE FROM _avis WHERE identifiant_A = 'AVIS-8';
DELETE FROM _illustre WHERE urlimg = 'https://planetekayak.fr/wp-content/uploads/2016/08/P6130152-Planete-Kayak-510x382.jpg';
DELETE FROM _TchatatorMessage WHERE identifiant_msg = 'MSG-2';

SELECT * FROM _avis;
SELECT * FROM _compteMembre;
SELECT * FROM _image;
SELECT * FROM _illustre;
SELECT * FROM _reponseAvis;
SELECT * FROM _mettrePouce;
SELECT * FROM _TchatatorMessage;

rollback;
