set schema 'pact';

/* --------------- FONCTION DE DELETE --------------- */

-- DELETE sur Table avis
CREATE OR REPLACE FUNCTION avis_delete() 
RETURNS trigger AS $$
BEGIN
  RAISE NOTICE 'Lavis avec identifiant % a été supprimé.', OLD.identifiant_A;
  RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_avis_delete
AFTER DELETE ON _avis
FOR EACH ROW
EXECUTE PROCEDURE avis_delete();

DELETE FROM _avis WHERE identifiant_A = 'AVIS-2';
