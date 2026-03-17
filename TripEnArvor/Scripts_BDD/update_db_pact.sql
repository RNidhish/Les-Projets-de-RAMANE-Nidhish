set schema 'pact';

/* --------------- TRIGGER POUR LA CONTRAITE FROZEN --------------- */

-- FROZEN sur la table _signale
CREATE OR REPLACE FUNCTION frozen_signale() RETURNS trigger as $$
BEGIN
  IF new.code_C <> old.code_C then
    raise exception 'La clé code_C ne peut pas être modifiée';
  END IF;
  IF new.identifiant_A <> old.identifiant_A then
    raise exception 'La clé identifiant_A ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_signale
BEFORE UPDATE OF code_C, identifiant_A 
ON _signale FOR EACH ROW
EXECUTE PROCEDURE frozen_signale();

-- FROZEN sur la table _mettrePouce
CREATE OR REPLACE FUNCTION frozen_mettrePouce() RETURNS trigger as $$
BEGIN
  IF new.identifiant_M <> old.identifiant_M then
    raise exception 'La clé identifiant_M ne peut pas être modifiée';
  END IF;
  IF new.identifiant_A <> old.identifiant_A then
    raise exception 'La clé identifiant_A ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_mettrePouce
BEFORE UPDATE OF identifiant_M, identifiant_A 
ON _mettrePouce FOR EACH ROW
EXECUTE PROCEDURE frozen_mettrePouce();

-- FROZEN sur la table _reponseAvis
CREATE OR REPLACE FUNCTION frozen_reponseAvis() RETURNS trigger as $$
BEGIN
  IF new.code_CP <> old.code_CP then
    raise exception 'La clé code_CP ne peut pas être modifiée';
  END IF;
  IF new.identifiant_A <> old.identifiant_A then
    raise exception 'La clé identifiant_A ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_reponseAvis
BEFORE UPDATE OF code_CP, identifiant_A 
ON _reponseAvis FOR EACH ROW
EXECUTE PROCEDURE frozen_reponseAvis();

-- FROZEN sur la table _facturation
CREATE OR REPLACE FUNCTION frozen_facturation() RETURNS trigger as $$
BEGIN
  IF new.identifiant_Fact <> old.identifiant_Fact then
    raise exception 'La clé primaire identifiant_Fact ne peut pas être modifiée';
  END IF;
  IF new.identifiant_O <> old.identifiant_O then
    raise exception 'La clé identifiant_O ne peut pas être modifiée';
  END IF;
  IF new.code_CP <> old.code_CP then
    raise exception 'La clé code_CP ne peut pas être modifiée';
  END IF;
  IF new.dateFacture <> old.dateFacture then
    raise exception 'La clé dateFacture ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_facturation
BEFORE UPDATE OF identifiant_Fact,identifiant_O,code_CP,dateFacture 
ON _facturation FOR EACH ROW
EXECUTE PROCEDURE frozen_facturation();

-- FROZEN sur la table _avis
CREATE OR REPLACE FUNCTION frozen_avis() RETURNS trigger as $$
BEGIN
  IF new.identifiant_A <> old.identifiant_A then
    raise exception 'La clé primaire identifiant_A ne peut pas être modifiée';
  END IF;
  IF new.commentaire <> old.commentaire then
    raise exception 'La clé commentaire ne peut pas être modifiée';
  END IF;
  IF new.dateRedaction <> old.dateRedaction then
    raise exception 'La clé dateRedaction ne peut pas être modifiée';
  END IF;
  IF new.dateVisite <> old.dateVisite then
    raise exception 'La clé dateVisite ne peut pas être modifiée';
  END IF;
  IF new.typeVisite <> old.typeVisite then
    raise exception 'La clé typeVisite ne peut pas être modifiée';
  END IF;
  IF new.titre_A <> old.titre_A then
    raise exception 'La clé titre_A ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_avis
BEFORE UPDATE OF identifiant_A,commentaire,dateRedaction,dateVisite,typeVisite,titre_A 
ON _avis FOR EACH ROW
EXECUTE PROCEDURE frozen_avis();

-- FROZEN sur code_C de la table _compte
CREATE OR REPLACE FUNCTION frozen_compte() RETURNS trigger as $$
BEGIN
  IF new.code_C <> old.code_C then
    raise exception 'La clé primaire code_C ne peut pas être modifiée';
  END IF;
  IF new.cptMembre <> old.cptMembre then
    raise exception 'La clé cptMembre ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_compte
BEFORE UPDATE OF code_C,cptMembre 
ON _compte FOR EACH ROW
EXECUTE PROCEDURE frozen_compte();

-- FROZEN sur la table _proPrive
CREATE OR REPLACE FUNCTION frozen_proPrive() RETURNS trigger as $$
BEGIN
  IF new.SIREN <> old.SIREN then
    raise exception 'La clé SIREN ne peut pas être modifiée';
  END IF;
  IF new.code_CPPR <> old.code_CPPR then
    raise exception 'La clé code_CPPR ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_proPrive
BEFORE UPDATE  
ON _proPrive FOR EACH ROW
EXECUTE PROCEDURE frozen_proPrive();

-- FROZEN de code_CPPU sur la table _proPublic
CREATE OR REPLACE FUNCTION frozen_proPublic() RETURNS trigger as $$
BEGIN
  IF new.code_CPPU <> old.code_CPPU then
    raise exception 'La clé primaire code_CPPU ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_proPublic
BEFORE UPDATE OF code_CPPU
ON _proPublic FOR EACH ROW
EXECUTE PROCEDURE frozen_proPublic();

-- FROZEN de identifiant_M sur la table _compteMembre
CREATE OR REPLACE FUNCTION frozen_compteMembre() RETURNS trigger as $$
BEGIN
  IF new.identifiant_M <> old.identifiant_M then
    raise exception 'La clé primaire identifiant_M ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_compteMembre
BEFORE UPDATE OF identifiant_M
ON _compteMembre FOR EACH ROW
EXECUTE PROCEDURE frozen_compteMembre();

-- FROZEN de code_CP sur la table _comptePro
CREATE OR REPLACE FUNCTION frozen_comptePro() RETURNS trigger as $$
BEGIN
  IF new.code_CP <> old.code_CP then
    raise exception 'La clé primaire code_CP ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_comptePro
BEFORE UPDATE OF code_CP
ON _comptePro FOR EACH ROW
EXECUTE PROCEDURE frozen_comptePro();

-- FROZEN sur la table _offre
CREATE OR REPLACE FUNCTION frozen_offre() RETURNS trigger as $$
BEGIN
  IF new.identifiant_O <> old.identifiant_O then
    raise exception 'La clé primaire identifiant_O ne peut pas être modifiée';
  END IF;
  IF new.typeOffre <> old.typeOffre then
    raise exception 'La clé typeOffre ne peut pas être modifiée';
  END IF;
  IF new.code_CP <> old.code_CP then
    raise exception 'La clé code_CP ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_offre
BEFORE UPDATE OF identifiant_O,typeOffre,code_CP 
ON _offre FOR EACH ROW
EXECUTE PROCEDURE frozen_offre();

-- FROZEN de identifiant_O sur la table _acces
CREATE OR REPLACE FUNCTION frozen_acces() RETURNS trigger as $$
BEGIN
  IF new.identifiant_O <> old.identifiant_O then
    raise exception 'La clé identifiant_O ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_acces
BEFORE UPDATE OF identifiant_O
ON _acces FOR EACH ROW
EXECUTE PROCEDURE frozen_acces();

-- FROZEN de identifiant_OR sur la table _offreRestaurant
CREATE OR REPLACE FUNCTION frozen_offreRestaurant() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OR <> old.identifiant_OR then
    raise exception 'La clé primaire identifiant_OR ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_offreRestaurant
BEFORE UPDATE OF identifiant_OR
ON _offreRestaurant FOR EACH ROW
EXECUTE PROCEDURE frozen_offreRestaurant();

-- FROZEN de identifiant_OR sur la table _servis
CREATE OR REPLACE FUNCTION frozen_servis() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OR <> old.identifiant_OR then
    raise exception 'La clé identifiant_OR ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_servis
BEFORE UPDATE OF identifiant_OR
ON _servis FOR EACH ROW
EXECUTE PROCEDURE frozen_servis();

-- FROZEN de identifiant_OR sur la table _possede
CREATE OR REPLACE FUNCTION frozen_possede() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OR <> old.identifiant_OR then
    raise exception 'La clé identifiant_OR ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_possede
BEFORE UPDATE OF identifiant_OR
ON _possede FOR EACH ROW
EXECUTE PROCEDURE frozen_possede();

-- FROZEN de identifiant_OV sur la table _offreVisite
CREATE OR REPLACE FUNCTION frozen_offreVisite() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OV <> old.identifiant_OV then
    raise exception 'La clé primaire identifiant_OV ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_offreVisite
BEFORE UPDATE OF identifiant_OV
ON _offreVisite FOR EACH ROW
EXECUTE PROCEDURE frozen_offreVisite();

-- FROZEN de identifiant_OV sur la table _propose
CREATE OR REPLACE FUNCTION frozen_propose() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OV <> old.identifiant_OV then
    raise exception 'La clé identifiant_OV ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_propose
BEFORE UPDATE OF identifiant_OV
ON _propose FOR EACH ROW
EXECUTE PROCEDURE frozen_propose();

-- FROZEN de identifiant_OP sur la table _offreParc
CREATE OR REPLACE FUNCTION frozen_offreParc() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OP <> old.identifiant_OP then
    raise exception 'La clé primaire identifiant_OP ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_offreParc
BEFORE UPDATE OF identifiant_OP
ON _offreParc FOR EACH ROW
EXECUTE PROCEDURE frozen_offreParc();

-- FROZEN de identifiant_Attr sur la table _attraction
CREATE OR REPLACE FUNCTION frozen_attraction() RETURNS trigger as $$
BEGIN
  IF new.identifiant_Attr <> old.identifiant_Attr then
    raise exception 'La clé primaire identifiant_Attr ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_attraction
BEFORE UPDATE OF identifiant_Attr
ON _attraction FOR EACH ROW
EXECUTE PROCEDURE frozen_attraction();

-- FROZEN sur la table _detient
CREATE OR REPLACE FUNCTION frozen_detient() RETURNS trigger as $$
BEGIN
  IF new.identifiant_Attr <> old.identifiant_Attr then
    raise exception 'La clé primaire identifiant_Attr ne peut pas être modifiée';
  END IF;
  IF new.identifiant_OP <> old.identifiant_OP then
    raise exception 'La clé identifiant_OP ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_detient
BEFORE UPDATE
ON _detient FOR EACH ROW
EXECUTE PROCEDURE frozen_detient();

-- FROZEN de identifiant_OA sur la table _offreActivite
CREATE OR REPLACE FUNCTION frozen_offreActivite() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OA <> old.identifiant_OA then
    raise exception 'La clé primaire identifiant_OA ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_offreActivite
BEFORE UPDATE OF identifiant_OA
ON _offreActivite FOR EACH ROW
EXECUTE PROCEDURE frozen_offreActivite();

-- FROZEN de identifiant_OA sur la table _inclus
CREATE OR REPLACE FUNCTION frozen_inclus() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OA <> old.identifiant_OA then
    raise exception 'La clé identifiant_OA ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_inclus
BEFORE UPDATE OF identifiant_OA
ON _inclus FOR EACH ROW
EXECUTE PROCEDURE frozen_inclus();

-- FROZEN de identifiant_OS sur la table _offreSpectacle
CREATE OR REPLACE FUNCTION frozen_offreSpectacle() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OS <> old.identifiant_OS then
    raise exception 'La clé primaire identifiant_OS ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_offreSpectacle
BEFORE UPDATE OF identifiant_OS
ON _offreSpectacle FOR EACH ROW
EXECUTE PROCEDURE frozen_offreSpectacle();

-- FROZEN de identifiant_OS sur la table _decritSpectacle
CREATE OR REPLACE FUNCTION frozen_decritSpectacle() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OS <> old.identifiant_OS then
    raise exception 'La clé identifiant_OS ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_decritSpectacle
BEFORE UPDATE OF identifiant_OS
ON _decritSpectacle FOR EACH ROW
EXECUTE PROCEDURE frozen_decritSpectacle();

-- FROZEN de identifiant_OV sur la table _decritVisite
CREATE OR REPLACE FUNCTION frozen_decritVisite() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OV <> old.identifiant_OV then
    raise exception 'La clé identifiant_OV ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_decritVisite
BEFORE UPDATE OF identifiant_OV
ON _decritVisite FOR EACH ROW
EXECUTE PROCEDURE frozen_decritVisite();

-- FROZEN de identifiant_OA sur la table _decritAct
CREATE OR REPLACE FUNCTION frozen_decritAct() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OA <> old.identifiant_OA then
    raise exception 'La clé identifiant_OA ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_decritAct
BEFORE UPDATE OF identifiant_OA
ON _decritAct FOR EACH ROW
EXECUTE PROCEDURE frozen_decritAct();

-- FROZEN de identifiant_OP sur la table _decritParc
CREATE OR REPLACE FUNCTION frozen_decritParc() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OP <> old.identifiant_OP then
    raise exception 'La clé identifiant_OP ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_decritParc
BEFORE UPDATE OF identifiant_OP
ON _decritParc FOR EACH ROW
EXECUTE PROCEDURE frozen_decritParc();

-- FROZEN de identifiant_OR sur la table _decritResto
CREATE OR REPLACE FUNCTION frozen_decritResto() RETURNS trigger as $$
BEGIN
  IF new.identifiant_OR <> old.identifiant_OR then
    raise exception 'La clé identifiant_OR ne peut pas être modifiée';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_frozen_decritResto
BEFORE UPDATE OF identifiant_OR
ON _decritResto FOR EACH ROW
EXECUTE PROCEDURE frozen_decritResto();

/* --------------- TRIGGER SUR UPDATE --------------- */

-- Trigger sur vue offreRestaurant 
CREATE OR REPLACE FUNCTION offreRestaurant_update() RETURNS TRIGGER AS $$
BEGIN
  
  UPDATE _offre 
    SET denominationPro_O   = COALESCE(NEW.denominationPro_O, OLD.denominationPro_O),     -- Si NEW.denomination_O est NULL, garde OLD.denomination_O
        titre               = COALESCE(NEW.titre, OLD.titre),                             -- Si NEW.titre est NULL, garde OLD.titre
        resume              = COALESCE(NEW.resume, OLD.resume),                           -- Si NEW.resume est NULL, garde OLD.resume
        description         = COALESCE(NEW.description, OLD.description),                 -- Si NEW.description est NULL, garde OLD.description
        coordTel_O          = COALESCE(NEW.coordTel_O, OLD.coordTel_O),                   -- Si NEW.coordTel_O est NULL, garde OLD.coordTel_O
        email_O             = COALESCE(NEW.email_O, OLD.email_O),
        siteWeb             = COALESCE(NEW.siteWeb, OLD.siteWeb),
        note                = COALESCE(NEW.note, OLD.note),
        nombreAvis          = COALESCE(NEW.nombreAvis, OLD.nombreAvis),
        tarifsMin           = COALESCE(NEW.tarifsMin, OLD.tarifsMin),
        nbBlackList         = COALESCE(NEW.nbBlackList, OLD.nbBlackList),
        dateModif           = CURRENT_DATE
    WHERE _offre.identifiant_O = OLD.identifiant_OR;

  UPDATE _offrerestaurant
    SET gammeprix           = COALESCE(NEW.gammeprix, OLD.gammeprix)
    WHERE _offrerestaurant.identifiant_OR = OLD.identifiant_OR;

  UPDATE _adresse
    SET ville               = COALESCE(NEW.ville, OLD.ville),
        codepostal          = COALESCE(NEW.codepostal, OLD.codepostal),
        numrue              = COALESCE(NEW.numrue, OLD.numrue),
        nomrue              = COALESCE(NEW.nomrue, OLD.nomrue),
        complementadr       = COALESCE(NEW.complementadr, OLD.complementadr)
    WHERE _adresse.identifiant_adr = (SELECT _offre.identifiant_adr FROM _offre WHERE _offre.identifiant_O = OLD.identifiant_OR);

  IF new.enligne <> old.enligne and new.enligne = true THEN
    UPDATE _offre SET nbJourEnLigne = fn_nbJoursEnLigne(OLD.identifiant_OR),
                      dateEnligne = CURRENT_DATE         
      WHERE _offre.identifiant_O = OLD.identifiant_OR;
  
  ELSIF new.enligne <> old.enligne and new.enligne = false THEN
    UPDATE _offre SET nbJourEnLigne = fn_nbJoursEnLigne(OLD.identifiant_OR),
                      dateEnLigne = NULL, 
                      dateHorsLigne = CURRENT_DATE
      WHERE _offre.identifiant_O = OLD.identifiant_OR;
  END IF;
  
  UPDATE _offre 
    SET enLigne           = COALESCE(NEW.enLigne, OLD.enLigne)
    WHERE _offre.identifiant_O = OLD.identifiant_OR;

--  UPDATE facturation SET identifiant_O = OLD.identifiant_OR WHERE facturation.identifiant_O =  OLD.identifiant_OR;

  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_offreRestaurant_update
INSTEAD OF UPDATE ON offreRestaurant
FOR EACH ROW
EXECUTE PROCEDURE offreRestaurant_update();

-- Trigger sur vue offreVisite
CREATE OR REPLACE FUNCTION offreVisite_update() RETURNS TRIGGER AS $$
BEGIN

  UPDATE _offre 
  SET denominationPro_O   = COALESCE(NEW.denominationPro_O, OLD.denominationPro_O),     -- Si NEW.denomination_O est NULL, garde OLD.denomination_O
      titre               = COALESCE(NEW.titre, OLD.titre),                             -- Si NEW.titre est NULL, garde OLD.titre
      resume              = COALESCE(NEW.resume, OLD.resume),                           -- Si NEW.resume est NULL, garde OLD.resume
      description         = COALESCE(NEW.description, OLD.description),                 -- Si NEW.description est NULL, garde OLD.description
      coordTel_O          = COALESCE(NEW.coordTel_O, OLD.coordTel_O),                   -- Si NEW.coordTel_O est NULL, garde OLD.coordTel_O
      email_O             = COALESCE(NEW.email_O, OLD.email_O),
      siteWeb             = COALESCE(NEW.siteWeb, OLD.siteWeb),
      note                = COALESCE(NEW.note, OLD.note),
      nombreAvis          = COALESCE(NEW.nombreAvis, OLD.nombreAvis),
      tarifsMin           = COALESCE(NEW.tarifsMin, OLD.tarifsMin),
      nbBlackList         = COALESCE(NEW.nbBlackList, OLD.nbBlackList),
      dateModif           = CURRENT_DATE
  WHERE _offre.identifiant_O = OLD.identifiant_OV;

  UPDATE _offreVisite
    SET duree_vis         = COALESCE(NEW.duree_vis, OLD.duree_vis),
        guidee            = COALESCE(NEW.guidee, OLD.guidee)
    WHERE _offreVisite.identifiant_OV = OLD.identifiant_OV;

  UPDATE _adresse
    SET ville             = COALESCE(NEW.ville, OLD.ville),
        codepostal        = COALESCE(NEW.codepostal, OLD.codepostal),
        numrue            = COALESCE(NEW.numrue, OLD.numrue),
        nomrue            = COALESCE(NEW.nomrue, OLD.nomrue),
        complementadr     = COALESCE(NEW.complementadr, OLD.complementadr)
    WHERE _adresse.identifiant_adr = (SELECT _offre.identifiant_adr FROM _offre WHERE _offre.identifiant_O = OLD.identifiant_OV);

  IF new.enligne <> old.enligne and new.enligne = true THEN
    UPDATE _offre SET nbJourEnLigne = fn_nbJoursEnLigne(OLD.identifiant_OV),
                      dateEnligne = CURRENT_DATE         
      WHERE _offre.identifiant_O = OLD.identifiant_OV;
  
  ELSIF new.enligne <> old.enligne and new.enligne = false THEN
    UPDATE _offre SET nbJourEnLigne = fn_nbJoursEnLigne(OLD.identifiant_OV),
                      dateEnLigne = NULL, 
                      dateHorsLigne = CURRENT_DATE
      WHERE _offre.identifiant_O = OLD.identifiant_OV;
  END IF;
  
  UPDATE _offre 
    SET enLigne           = COALESCE(NEW.enLigne, OLD.enLigne)
    WHERE _offre.identifiant_O = OLD.identifiant_OV;

  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_offreVisite_update
INSTEAD OF UPDATE ON offreVisite
FOR EACH ROW
EXECUTE PROCEDURE offreVisite_update();

-- Trigger sur vue offreParc 
CREATE OR REPLACE FUNCTION offreParc_update() RETURNS TRIGGER AS $$
BEGIN

  UPDATE _offre 
  SET denominationPro_O   = COALESCE(NEW.denominationPro_O, OLD.denominationPro_O),     -- Si NEW.denomination_O est NULL, garde OLD.denomination_O
      titre               = COALESCE(NEW.titre, OLD.titre),                             -- Si NEW.titre est NULL, garde OLD.titre
      resume              = COALESCE(NEW.resume, OLD.resume),                           -- Si NEW.resume est NULL, garde OLD.resume
      description         = COALESCE(NEW.description, OLD.description),                 -- Si NEW.description est NULL, garde OLD.description
      coordTel_O          = COALESCE(NEW.coordTel_O, OLD.coordTel_O),                   -- Si NEW.coordTel_O est NULL, garde OLD.coordTel_O
      email_O             = COALESCE(NEW.email_O, OLD.email_O),
      siteWeb             = COALESCE(NEW.siteWeb, OLD.siteWeb),
      note                = COALESCE(NEW.note, OLD.note),
      nombreAvis          = COALESCE(NEW.nombreAvis, OLD.nombreAvis),
      tarifsMin           = COALESCE(NEW.tarifsMin, OLD.tarifsMin),
      nbBlackList         = COALESCE(NEW.nbBlackList, OLD.nbBlackList),
      dateModif           = CURRENT_DATE
  WHERE _offre.identifiant_O = OLD.identifiant_OP;

  UPDATE _offreParc
    SET nbattraction      = COALESCE(NEW.nbAttraction, OLD.nbAttraction)
    WHERE _offreParc.identifiant_OP = OLD.identifiant_OP;

  UPDATE _adresse
    SET ville             = COALESCE(NEW.ville, OLD.ville),
        codepostal        = COALESCE(NEW.codepostal, OLD.codepostal),
        numrue            = COALESCE(NEW.numrue, OLD.numrue),
        nomrue            = COALESCE(NEW.nomrue, OLD.nomrue),
        complementadr     = COALESCE(NEW.complementadr, OLD.complementadr)
    WHERE _adresse.identifiant_adr = (SELECT _offre.identifiant_adr FROM _offre WHERE _offre.identifiant_O = OLD.identifiant_OP);

  IF new.enligne <> old.enligne and new.enligne = true THEN
    UPDATE _offre SET nbJourEnLigne = fn_nbJoursEnLigne(OLD.identifiant_OP),
                      dateEnligne = CURRENT_DATE         
      WHERE _offre.identifiant_O = OLD.identifiant_OP;
  
  ELSIF new.enligne <> old.enligne and new.enligne = false THEN
    UPDATE _offre SET nbJourEnLigne = fn_nbJoursEnLigne(OLD.identifiant_OP),
                      dateEnLigne = NULL, 
                      dateHorsLigne = CURRENT_DATE
      WHERE _offre.identifiant_O = OLD.identifiant_OP;
  END IF;
  
  UPDATE _offre 
    SET enLigne           = COALESCE(NEW.enLigne, OLD.enLigne)
    WHERE _offre.identifiant_O = OLD.identifiant_OP;
    
  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_offreParc_update
INSTEAD OF UPDATE ON offreParc
FOR EACH ROW
EXECUTE PROCEDURE offreParc_update();

-- Trigger sur vue offreSpectacle 
CREATE OR REPLACE FUNCTION offreSpectacle_update() RETURNS TRIGGER AS $$
BEGIN

  UPDATE _offre 
  SET denominationPro_O   = COALESCE(NEW.denominationPro_O, OLD.denominationPro_O),     -- Si NEW.denomination_O est NULL, garde OLD.denomination_O
      titre               = COALESCE(NEW.titre, OLD.titre),                             -- Si NEW.titre est NULL, garde OLD.titre
      resume              = COALESCE(NEW.resume, OLD.resume),                           -- Si NEW.resume est NULL, garde OLD.resume
      description         = COALESCE(NEW.description, OLD.description),                 -- Si NEW.description est NULL, garde OLD.description
      coordTel_O          = COALESCE(NEW.coordTel_O, OLD.coordTel_O),                   -- Si NEW.coordTel_O est NULL, garde OLD.coordTel_O
      email_O             = COALESCE(NEW.email_O, OLD.email_O),
      siteWeb             = COALESCE(NEW.siteWeb, OLD.siteWeb),
      note                = COALESCE(NEW.note, OLD.note),
      nombreAvis          = COALESCE(NEW.nombreAvis, OLD.nombreAvis),
      tarifsMin           = COALESCE(NEW.tarifsMin, OLD.tarifsMin),
      nbBlackList         = COALESCE(NEW.nbBlackList, OLD.nbBlackList),
      dateModif           = CURRENT_DATE
  WHERE _offre.identifiant_O = OLD.identifiant_OS;

  UPDATE _offreSpectacle
    SET duree_S           = COALESCE(NEW.duree_S, OLD.duree_S),
        capaciteAccueil   = COALESCE(NEW.capaciteAccueil, OLD.capaciteAccueil)
    WHERE _offreSpectacle.identifiant_OS = OLD.identifiant_OS;

  UPDATE _adresse
    SET ville             = COALESCE(NEW.ville, OLD.ville),
        codepostal        = COALESCE(NEW.codepostal, OLD.codepostal),
        numrue            = COALESCE(NEW.numrue, OLD.numrue),
        nomrue            = COALESCE(NEW.nomrue, OLD.nomrue),
        complementadr     = COALESCE(NEW.complementadr, OLD.complementadr)
    WHERE _adresse.identifiant_adr = (SELECT _offre.identifiant_adr FROM _offre WHERE _offre.identifiant_O = OLD.identifiant_OS);

  IF new.enligne <> old.enligne and new.enligne = true THEN
    UPDATE _offre SET nbJourEnLigne = fn_nbJoursEnLigne(OLD.identifiant_OS),
                      dateEnligne = CURRENT_DATE         
      WHERE _offre.identifiant_O = OLD.identifiant_OS;
  
  ELSIF new.enligne <> old.enligne and new.enligne = false THEN
    UPDATE _offre SET nbJourEnLigne = fn_nbJoursEnLigne(OLD.identifiant_OS),
                      dateEnLigne = NULL, 
                      dateHorsLigne = CURRENT_DATE
      WHERE _offre.identifiant_O = OLD.identifiant_OS;
  END IF;
  
  UPDATE _offre 
    SET enLigne           = COALESCE(NEW.enLigne, OLD.enLigne)
    WHERE _offre.identifiant_O = OLD.identifiant_OS;

  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_offreSpectacle_update
INSTEAD OF UPDATE ON offreSpectacle
FOR EACH ROW
EXECUTE PROCEDURE offreSpectacle_update();

-- Trigger sur vue offreActivite
CREATE OR REPLACE FUNCTION offreActivite_update() RETURNS TRIGGER AS $$
BEGIN

  UPDATE _offre 
  SET denominationPro_O   = COALESCE(NEW.denominationPro_O, OLD.denominationPro_O),     -- Si NEW.denomination_O est NULL, garde OLD.denomination_O
      titre               = COALESCE(NEW.titre, OLD.titre),                             -- Si NEW.titre est NULL, garde OLD.titre
      resume              = COALESCE(NEW.resume, OLD.resume),                           -- Si NEW.resume est NULL, garde OLD.resume
      description         = COALESCE(NEW.description, OLD.description),                 -- Si NEW.description est NULL, garde OLD.description
      coordTel_O          = COALESCE(NEW.coordTel_O, OLD.coordTel_O),                   -- Si NEW.coordTel_O est NULL, garde OLD.coordTel_O
      email_O             = COALESCE(NEW.email_O, OLD.email_O),
      siteWeb             = COALESCE(NEW.siteWeb, OLD.siteWeb),
      note                = COALESCE(NEW.note, OLD.note),
      nombreAvis          = COALESCE(NEW.nombreAvis, OLD.nombreAvis),
      tarifsMin           = COALESCE(NEW.tarifsMin, OLD.tarifsMin),
      nbBlackList         = COALESCE(NEW.nbBlackList, OLD.nbBlackList),
      dateModif           = CURRENT_DATE
  WHERE _offre.identifiant_O = OLD.identifiant_OA;

  UPDATE _offreActivite
    SET duree_Act         = COALESCE(NEW.duree_Act, OLD.duree_Act),
        ageRequis_Act     = COALESCE(NEW.ageRequis_Act, OLD.ageRequis_Act)
    WHERE _offreActivite.identifiant_OA = OLD.identifiant_OA;

  UPDATE _adresse
    SET ville             = COALESCE(NEW.ville, OLD.ville),
        codepostal        = COALESCE(NEW.codepostal, OLD.codepostal),
        numrue            = COALESCE(NEW.numrue, OLD.numrue),
        nomrue            = COALESCE(NEW.nomrue, OLD.nomrue),
        complementadr     = COALESCE(NEW.complementadr, OLD.complementadr)
    WHERE _adresse.identifiant_adr = (SELECT _offre.identifiant_adr FROM _offre WHERE _offre.identifiant_O = OLD.identifiant_OA);

  IF new.enligne <> old.enligne and new.enligne = true THEN
    UPDATE _offre SET nbJourEnLigne = fn_nbJoursEnLigne(OLD.identifiant_OA),
                      dateEnligne = CURRENT_DATE         
      WHERE _offre.identifiant_O = OLD.identifiant_OA;
  
  ELSIF new.enligne <> old.enligne and new.enligne = false THEN
    UPDATE _offre SET nbJourEnLigne = fn_nbJoursEnLigne(OLD.identifiant_OA),
                      dateEnLigne = NULL, 
                      dateHorsLigne = CURRENT_DATE
      WHERE _offre.identifiant_O = OLD.identifiant_OA;
  END IF;
  
  UPDATE _offre 
    SET enLigne           = COALESCE(NEW.enLigne, OLD.enLigne)
    WHERE _offre.identifiant_O = OLD.identifiant_OA;
  
  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_offreActivite_update
INSTEAD OF UPDATE ON offreActivite
FOR EACH ROW
EXECUTE PROCEDURE offreActivite_update();

-- Trigger sur vue proPrive
CREATE OR REPLACE FUNCTION proPrive_update() RETURNS TRIGGER AS $$
BEGIN

  UPDATE _proPrive 
  SET SIREN               = COALESCE(NEW.SIREN, OLD.SIREN),                             
      IBAN                = COALESCE(NEW.IBAN, OLD.IBAN),                           
      BIC                 = COALESCE(NEW.BIC, OLD.BIC),                 
      mandatSEPA          = COALESCE(NEW.mandatSEPA, OLD.mandatSEPA)
  WHERE _proPrive.code_CPPR = OLD.code_CPPR;

  UPDATE _compte
    SET motDePasse_C        = COALESCE(NEW.motDePasse_C, OLD.motDePasse_C),
        nom_C               = COALESCE(NEW.nom_C, OLD.nom_C),
        prenom_C            = COALESCE(NEW.prenom_C, OLD.prenom_C),
        tel_C               = COALESCE(NEW.tel_C, OLD.tel_C),
        email_C             = COALESCE(NEW.email_C, OLD.email_C)
    WHERE _compte.code_C = OLD.code_CPPR;

  UPDATE _comptePro
    SET denomination        = COALESCE(NEW.denomination, OLD.denomination)
    WHERE _comptePro.code_CP = OLD.code_CPPR;

  UPDATE _adresse
    SET ville               = COALESCE(NEW.ville, OLD.ville),
        codepostal          = COALESCE(NEW.codepostal, OLD.codepostal),
        numrue              = COALESCE(NEW.numrue, OLD.numrue),
        nomrue              = COALESCE(NEW.nomrue, OLD.nomrue),
        complementadr       = COALESCE(NEW.complementadr, OLD.complementadr)
    WHERE _adresse.identifiant_adr = (SELECT _compte.identifiant_adr FROM _compte WHERE _compte.code_C = OLD.code_CPPR);

  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_proPrive_update
INSTEAD OF UPDATE ON proPrive
FOR EACH ROW
EXECUTE PROCEDURE proPrive_update();


-- Trigger sur vue proPublic
CREATE OR REPLACE FUNCTION proPublic_update() RETURNS TRIGGER AS $$
BEGIN
  UPDATE _compte
    SET motDePasse_C        = COALESCE(NEW.motDePasse_C, OLD.motDePasse_C),
        nom_C               = COALESCE(NEW.nom_C, OLD.nom_C),
        prenom_C            = COALESCE(NEW.prenom_C, OLD.prenom_C),
        tel_C               = COALESCE(NEW.tel_C, OLD.tel_C),
        email_C             = COALESCE(NEW.email_C, OLD.email_C)
    WHERE _compte.code_C = OLD.code_CPPU;

  UPDATE _comptePro
    SET denomination        = COALESCE(NEW.denomination, OLD.denomination)
    WHERE _comptePro.code_CP = OLD.code_CPPU;

  UPDATE _adresse
    SET ville               = COALESCE(NEW.ville, OLD.ville),
        codepostal          = COALESCE(NEW.codepostal, OLD.codepostal),
        numrue              = COALESCE(NEW.numrue, OLD.numrue),
        nomrue              = COALESCE(NEW.nomrue, OLD.nomrue),
        complementadr       = COALESCE(NEW.complementadr, OLD.complementadr)
    WHERE _adresse.identifiant_adr = (SELECT _compte.identifiant_adr FROM _compte WHERE _compte.code_C = OLD.code_CPPU);

  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_proPublic_update
INSTEAD OF UPDATE ON proPublic
FOR EACH ROW
EXECUTE PROCEDURE proPublic_update();


-- Trigger sur vue compteMembre
CREATE OR REPLACE FUNCTION compteMembre_update() RETURNS TRIGGER AS $$
BEGIN

  UPDATE _compteMembre 
  SET pseudo                = COALESCE(NEW.pseudo, OLD.pseudo)
  WHERE _compteMembre.identifiant_M = OLD.identifiant_M;

  UPDATE _compte
    SET motDePasse_C        = COALESCE(NEW.motDePasse_C, OLD.motDePasse_C),
        nom_C               = COALESCE(NEW.nom_C, OLD.nom_C),
        prenom_C            = COALESCE(NEW.prenom_C, OLD.prenom_C),
        tel_C               = COALESCE(NEW.tel_C, OLD.tel_C),
        email_C             = COALESCE(NEW.email_C, OLD.email_C)
    WHERE _compte.code_C = OLD.identifiant_M;

  UPDATE _adresse
    SET ville               = COALESCE(NEW.ville, OLD.ville),
        codepostal          = COALESCE(NEW.codepostal, OLD.codepostal),
        numrue              = COALESCE(NEW.numrue, OLD.numrue),
        nomrue              = COALESCE(NEW.nomrue, OLD.nomrue),
        complementadr       = COALESCE(NEW.complementadr, OLD.complementadr)
    WHERE _adresse.identifiant_adr = (SELECT _compte.identifiant_adr FROM _compte WHERE _compte.code_C = OLD.identifiant_M);

  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_compteMembre_update
INSTEAD OF UPDATE ON compteMembre
FOR EACH ROW
EXECUTE PROCEDURE compteMembre_update();

-- Trigger sur vue assigner
CREATE OR REPLACE FUNCTION assigner_update() RETURNS TRIGGER AS $$
BEGIN
  UPDATE _horaire
    SET identifiant_Hor        = COALESCE(NEW.identifiant_Hor, OLD.identifiant_Hor),
    jour                       = COALESCE(NEW.jour, OLD.jour),
    ouvertureMatin             = COALESCE(NEW.ouvertureMatin, OLD.ouvertureMatin),
    ouvertureSoir              = COALESCE(NEW.ouvertureSoir, OLD.ouvertureSoir),
    fermetureMatin             = COALESCE(NEW.fermetureMatin, OLD.fermetureMatin),
    fermetureSoir              = COALESCE(NEW.fermetureSoir, OLD.fermetureSoir)
    WHERE _horaire.identifiant_Hor = OLD.identifiant_Hor;
  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_assigner_update
INSTEAD OF UPDATE ON assigner
FOR EACH ROW
EXECUTE PROCEDURE assigner_update();

-- Trigger sur vue detient
CREATE OR REPLACE FUNCTION detient_update() RETURNS TRIGGER AS $$
BEGIN
  UPDATE _attraction
    SET nom                    = COALESCE(NEW.nom, OLD.nom),
    ageRequis_Attr             = COALESCE(NEW.ageRequis_Attr, OLD.ageRequis_Attr)
    WHERE _attraction.identifiant_Attr = OLD.identifiant_Attr;
  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_detient_update
INSTEAD OF UPDATE ON detient
FOR EACH ROW
EXECUTE PROCEDURE detient_update();

-- Trigger sur vue inclus
CREATE OR REPLACE FUNCTION inclus_update() RETURNS TRIGGER AS $$
BEGIN
  UPDATE _prestation
    SET prestation            = COALESCE(NEW.prestation, OLD.prestation),
    description_P             = COALESCE(NEW.description_P, OLD.description_P)
    WHERE _prestation.identifiant_Presta = OLD.identifiant_Presta;
  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_inclus_update
INSTEAD OF UPDATE ON inclus
FOR EACH ROW
EXECUTE PROCEDURE inclus_update();

-- fonction sur la table _infoOption
CREATE OR REPLACE FUNCTION lancement_infoOption() RETURNS trigger AS $$
BEGIN
    IF NEW.semaineLancement_Opt < DATE_TRUNC('week', CURRENT_DATE) THEN
        RAISE EXCEPTION 'La semaine de lancement ne peut pas être modifiée car elle a déjà commencé.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_semaine_lancement
BEFORE UPDATE ON _infoOption
FOR EACH ROW
EXECUTE FUNCTION lancement_infoOption();


-- Trigger sur la vue avis
CREATE OR REPLACE FUNCTION avis_update() RETURNS TRIGGER AS $$
BEGIN
  UPDATE _avis
    SET commentaire       = COALESCE(NEW.commentaire, OLD.commentaire),
        aUneImage_A       = COALESCE(NEW.aUneImage_A, OLD.aUneImage_A),
        estLu             = COALESCE(NEW.estLu, OLD.estLu),
        nbSignalement     = COALESCE(NEW.nbSignalement, OLD.nbSignalement)
        
    WHERE _avis.identifiant_A = OLD.identifiant_A;
  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_avis_update
INSTEAD OF UPDATE ON avis
FOR EACH ROW
EXECUTE PROCEDURE avis_update();


-- Trigger sur la vue reponseAvis
CREATE OR REPLACE FUNCTION reponseAvis_update() RETURNS TRIGGER AS $$
BEGIN
  UPDATE _reponseAvis
    SET commentaire_R            = COALESCE(NEW.commentaire_R, OLD.commentaire_R),
        dateRedaction            = CURRENT_DATE,
        code_CP                  = OLD.code_CP,
        identifiant_A            = OLD.identifiant_A
        
    WHERE _reponseAvis.identifiant_A = OLD.identifiant_A AND _reponseAvis.code_CP = OLD.code_CP;
  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_reponseAvis_update
INSTEAD OF UPDATE ON reponseAvis
FOR EACH ROW
EXECUTE PROCEDURE reponseAvis_update();


-- Trigger sur la vue mettrePouce
CREATE OR REPLACE FUNCTION mettrePouce_update() RETURNS TRIGGER AS $$
BEGIN
    UPDATE _mettrePouce
      SET estPositif = NEW.estPositif 
      WHERE _mettrePouce.identifiant_A = OLD.identifiant_A AND _mettrePouce.identifiant_M = OLD.identifiant_M;
  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_mettrePouce_update
INSTEAD OF UPDATE ON mettrePouce
FOR EACH ROW
EXECUTE PROCEDURE mettrePouce_update();


-- Trigger sur vue facturation
create or replace function facturation_update() returns trigger as $$
DECLARE
  idFact VARCHAR(20) = (SELECT fact.identifiant_Fact FROM _facturation fact WHERE fact.identifiant_O = new.identifiant_O AND fact.dateFacture = (DATE_TRUNC('month', CURRENT_DATE) + INTERVAL '1 month'));
BEGIN

  UPDATE _facturation 
    SET nbJourEnLigne = pact.fn_nbJoursEnLigne(new.identifiant_O),
        montant = pact.fn_calcule_montant(new.identifiant_O)
    WHERE _facturation.identifiant_Fact = idFact;
  
RETURN new;
END;
$$ language 'plpgsql';

CREATE TRIGGER tg_facturation_lancement
INSTEAD OF UPDATE ON facturation
FOR EACH ROW
EXECUTE FUNCTION facturation_update();

/*
-- Update sur TchatatorMessage
CREATE OR REPLACE FUNCTION message_estLu()
RETURNS TRIGGER AS $$
BEGIN
    IF OLD.estLu <> true THEN
        UPDATE _TchatatorMessage
        SET estLu = true
        WHERE identifiant_msg = OLD.identifiant_msg;
    END IF;
    RETURN NULL;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_message_estLu
BEFORE UPDATE ON _TchatatorMessage
FOR EACH ROW
WHEN (NEW.estLu IS DISTINCT FROM OLD.estLu)
EXECUTE FUNCTION message_estLu();
*/
/* --------------- TEST D'UPDATE --------------- */

start transaction;
-- Exemple update sur les offres
UPDATE offreRestaurant SET email_O = 'testetest@teste.test' WHERE identifiant_OR = 'OFFRE-1';
UPDATE offreRestaurant SET gammePrix = '€', ville = 'TEST' WHERE identifiant_OR = 'OFFRE-6';
UPDATE offreVisite SET duree_vis = '00:01:11' WHERE identifiant_OV = 'OFFRE-3';

-- Exemple update sur les comptes
UPDATE compteMembre SET email_C = 'testetest@a.test', pseudo = 'Testeur' WHERE identifiant_M = 'COMPTE-1';
UPDATE compteMembre SET email_C = 'rdlnk@example.com_'WHERE identifiant_M = 'COMPTE-1';
UPDATE compteMembre SET email_C = 'rdlnk@example.com'WHERE identifiant_M = 'COMPTE-1';
UPDATE proPrive SET email_C = 'testessai@b.test', denomination = 'WEB Testeur', mandatsepa = 'true' WHERE code_CPPR = 'COMPTE-6';
UPDATE proPublic SET email_C = 'testessaipu@c.test', denomination = 'Comptable Pasquet' WHERE code_CPPU = 'COMPTE-5';

-- Exemple update pour les attractions
UPDATE detient SET ageRequis_Attr = 3, nom = 'Grand HUIT' WHERE identifiant_Attr = 'ATTR-2';

-- Exemple update pour les prestations
UPDATE inclus SET description_P = 'Spectacle de magie pour enfants', prestation = 'Magicien' WHERE identifiant_Presta = 'PRESTA-2';

-- Exemple update pour les offres (la mise en ligne)
UPDATE offreRestaurant  SET enLigne = false WHERE identifiant_OR = 'OFFRE-1';
UPDATE offreParc        SET enLigne = false WHERE identifiant_OP = 'OFFRE-5';
UPDATE offreParc        SET enLigne = true  WHERE identifiant_OP = 'OFFRE-5';
UPDATE offreSpectacle   SET enLigne = true  WHERE identifiant_OS = 'OFFRE-4';

SELECT * FROM _avis;
SELECT * FROM _mettrePouce;
SELECT * FROM _TchatatorMessage;

-- Exemple update pour mettre un pouce
UPDATE mettrePouce SET estPositif = false WHERE identifiant_A = 'AVIS-1' AND identifiant_M = 'COMPTE-1';
UPDATE mettrePouce SET estPositif = true  WHERE identifiant_A = 'AVIS-1' AND identifiant_M = 'COMPTE-2';
UPDATE mettrePouce SET estPositif = true  WHERE identifiant_A = 'AVIS-1' AND identifiant_M = 'COMPTE-2';

UPDATE _TchatatorMessage SET estLu = true WHERE identifiant_msg = 'MSG-3';

SELECT * FROM _offre;
SELECT * FROM _offreRestaurant;
SELECT * FROM offreRestaurant;
SELECT * FROM _offreVisite;
SELECT * FROM offreVisite;
SELECT * FROM _adresse;
SELECT * FROM _compte;
SELECT * FROM _compteMembre;
SELECT * FROM compteMembre;
SELECT * FROM _proPrive;
SELECT * FROM proPrive;
SELECT * FROM _facturation;
SELECT * FROM _avis;
SELECT * FROM _mettrePouce;
SELECT * FROM _TchatatorMessage;

rollback;
