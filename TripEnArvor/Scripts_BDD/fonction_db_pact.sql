set schema 'pact';

/* --------------- CREATION DES FONCTIONS --------------- */
-- Fonction qui retourne le montant actuelle de la facturation
CREATE OR REPLACE FUNCTION fn_calcule_montant(idOffre VARCHAR(20)) RETURNS FLOAT AS $$
DECLARE
  total             FLOAT       = 0.0;
  prix_Premium      FLOAT       = (SELECT _type.prix_Type   FROM pact._type   WHERE typeOffre = 'Premium');
  prix_Standard     FLOAT       = (SELECT _type.prix_Type   FROM pact._type   WHERE typeOffre = 'Standard');
  prix_enRelief     FLOAT       = (SELECT _option.prix_Opt  FROM pact._option WHERE identifiant_Opt = 1);
  prix_alaUne       FLOAT       = (SELECT _option.prix_Opt  FROM pact._option WHERE identifiant_Opt = 2);
  nbJourEnLigne     INTEGER     = (SELECT pact.fn_nbJoursEnLigne(idOffre));
  offre_type        VARCHAR(15) = (SELECT _offre.typeOffre  FROM pact._offre  WHERE identifiant_O = idOffre);
  infoOpt   RECORD;
BEGIN

  IF offre_type = 'Premium' THEN
    total = nbJourEnLigne * prix_Premium;
  ELSIF offre_type = 'Standard' THEN
    total = nbJourEnLigne * prix_Standard;
  END IF;

  FOR infoOpt IN
   SELECT * FROM pact._infoOption WHERE identifiant_O = idOffre
  LOOP
    IF infoOpt.identifiant_opt = 1 THEN
      IF infoOpt.semaineLancement_Opt < CURRENT_DATE AND DATE_PART('month', infoOpt.semaineLancement_Opt) = DATE_PART('month', CURRENT_DATE) AND DATE_PART('year', infoOpt.semaineLancement_Opt) = DATE_PART('year', CURRENT_DATE) THEN
        total = total + infoOpt.duree_Opt * prix_enRelief;
      END IF;
    ELSIF infoOpt.identifiant_opt = 2 THEN
      IF infoOpt.semaineLancement_Opt < CURRENT_DATE AND DATE_PART('month', infoOpt.semaineLancement_Opt) = DATE_PART('month', CURRENT_DATE) AND DATE_PART('year', infoOpt.semaineLancement_Opt) = DATE_PART('year', CURRENT_DATE) THEN
        total = total + infoOpt.duree_Opt * prix_alaUne;
      END IF;
    END IF;  
  END LOOP;
  
  RETURN total;
END;
$$ language 'plpgsql';

-- Fonction qui retourne le nombre de jour où l'offre a était actif dans le mois
CREATE OR REPLACE FUNCTION fn_nbJoursEnLigne(idOffre VARCHAR(20)) RETURNS INTEGER AS $$
DECLARE
  nbj           INTEGER = 0;
  nbJourEnLigne INTEGER = (SELECT _offre.nbJourEnLigne  FROM pact._offre WHERE identifiant_O = idOffre); -- Resultat final, on récupere l'ancien pour être vérifier qu'il est sur ce mois 
  enLigne       BOOLEAN = (SELECT _offre.enLigne        FROM pact._offre WHERE identifiant_O = idOffre);
  dateEnLigne   DATE    = (SELECT _offre.dateEnLigne    FROM pact._offre WHERE identifiant_O = idOffre);
  dateHorsLigne DATE    = (SELECT _offre.dateHorsLigne  FROM pact._offre WHERE identifiant_O = idOffre);
BEGIN
  -- Si le mois est différent cela veut dire que qu'on a changer de moi donc on efface le nbJour 
  IF DATE_PART('month', dateEnLigne) < DATE_PART('month', CURRENT_DATE) OR DATE_PART('month', dateHorsLigne) < DATE_PART('month', CURRENT_DATE) THEN
    nbJourEnLigne = 0;
    
  END IF;
  
  IF enLigne = true THEN
    IF DATE_PART('month', dateEnLigne) <> DATE_PART('month', CURRENT_DATE) THEN 
      nbj = DATE_PART('day', CURRENT_DATE);
    ELSE
      nbj = CURRENT_DATE - dateEnLigne;
    END IF;
    IF CURRENT_DATE = dateEnLigne THEN
      nbj = nbj + 1;
    END IF;
  END IF;
  nbJourEnLigne = nbJourEnLigne + nbj;
  
  RETURN nbJourEnLigne;
END;
$$ language 'plpgsql';

-- Fonction qui génère une facturation pour toutes les offres (il faut l'appeler qu'une fois par mois)
CREATE OR REPLACE FUNCTION insert_all_facturation() RETURNS VOID AS $$
DECLARE
  offre RECORD;
BEGIN
  FOR offre IN
   SELECT * FROM pact._offre
  LOOP
  
  UPDATE _offre SET nbJourEnLigne = fn_nbJoursEnLigne(offre.identifiant_O) 
    WHERE _offre.identifiant_O = offre.identifiant_O
  ;

  INSERT INTO _facturation(identifiant_Fact, identifiant_O, code_CP, montant, nbJourEnLigne)
    VALUES (CONCAT('FACT-',DATE_PART('year', CURRENT_DATE + INTERVAL '1 month') ,'-',nextval('pact.idFact_seq')), offre.identifiant_O, offre.code_CP, pact.fn_calcule_montant(offre.identifiant_O), fn_nbJoursEnLigne(offre.identifiant_O))
  ;
  
  END LOOP;

END;
$$ language 'plpgsql';

-- Fonction qui génère une nouvelle clé API
CREATE OR REPLACE FUNCTION generer_cleAPI()
RETURNS TEXT AS $$
DECLARE
    valeurs TEXT := 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-_';
    cleAPI TEXT := '';
    longueur INT := FLOOR(RANDOM() * (50 - 40 + 1)) + 40;
BEGIN
    FOR i IN 1..longueur
    LOOP
        cleAPI := cleAPI || SUBSTR(valeurs, FLOOR(RANDOM() * LENGTH(valeurs))::integer + 1, 1);
    END LOOP;
    RETURN cleAPI;
END;
$$ LANGUAGE plpgsql;

-- Fonction qui attribut une clé API à tous les comptes qui n'en ont pas
CREATE OR REPLACE FUNCTION attribuer_cleAPI() RETURNS TRIGGER AS $$
DECLARE
    comptes RECORD;
BEGIN
    FOR comptes IN SELECT code_C FROM _compte WHERE cleAPI IS NULL LOOP
        UPDATE _compte
        SET cleAPI = generer_cleAPI()
        WHERE code_C = comptes.code_C;
    END LOOP;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_attribuer_cleAPI
AFTER INSERT ON _compte
FOR EACH ROW
EXECUTE FUNCTION attribuer_cleAPI();
