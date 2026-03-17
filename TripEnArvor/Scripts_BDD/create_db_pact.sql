drop schema if exists pact cascade;
create schema pact;
set schema 'pact';

/* --------------- CREATION DES TABLES --------------- */

-- Table Adresse
CREATE TABLE _adresse (
  identifiant_adr VARCHAR(20) PRIMARY KEY,
  ville VARCHAR(50) NOT NULL,
  codePostal NUMERIC(5) NOT NULL CHECK (codePostal::TEXT ~ '^\d{5}$'),
  numRue INTEGER,
  nomRue VARCHAR(50) NOT NULL,
  complementAdr VARCHAR(100)
);

-- Table Compte {Abstract}
CREATE TABLE _compte (
  code_C VARCHAR(20) PRIMARY KEY,
  motDePasse_C VARCHAR(255) NOT NULL,
  nom_C VARCHAR(50) NOT NULL,
  prenom_C VARCHAR(50) NOT NULL,
  tel_C VARCHAR(15) UNIQUE CHECK (tel_C ~ '^\+?(\d{1,3})?[-.\s]?(\(?\d{1,4}\)?)?[-.\s]?\d{1,4}[-.\s]?\d{1,4}[-.\s]?\d{1,9}$'),
  email_C VARCHAR(51) UNIQUE CHECK (email_C ~ '^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}_?$'),
  identifiant_adr VARCHAR(20) REFERENCES _adresse(identifiant_adr),
  cptMembre BOOLEAN NOT NULL,
  cleAPI VARCHAR(50) UNIQUE
);

-- Table Compte Membre 
CREATE TABLE _compteMembre (
  identifiant_M VARCHAR(20) PRIMARY KEY REFERENCES _compte(code_C),
  pseudo VARCHAR(50) NOT NULL
);

-- Table Compte Professionnel {Abstract}
CREATE TABLE _comptePro (
  code_CP VARCHAR(20) PRIMARY KEY REFERENCES _compte(code_C),
  denomination VARCHAR(50) NOT NULL
);

-- Table Compte professionnel privée
CREATE TABLE _proPrive (
  code_CPPR VARCHAR(20) REFERENCES _comptePro(code_CP),
  SIREN NUMERIC(9) PRIMARY KEY CHECK (SIREN::TEXT ~ '^\d{9}$'),
  IBAN VARCHAR(34) UNIQUE CHECK((IBAN IS NULL) OR (IBAN::TEXT ~ '^[A-Z]{2}[0-9]{2}[A-Z0-9]{1,30}$')),
  BIC VARCHAR(11) CHECK((BIC IS NULL) OR (BIC::TEXT ~ '^[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}([A-Z0-9]{3})?$')),
  mandatSEPA BOOLEAN DEFAULT FALSE
  );

-- Table Compte professionnel public
CREATE TABLE _proPublic (
  code_CPPU VARCHAR(20) PRIMARY KEY REFERENCES _comptePro(code_CP)
);

-- Table type
CREATE TABLE _type (
  typeOffre VARCHAR(15) PRIMARY KEY,
  prix_Type FLOAT NOT NULL
);

-- Table Offre {Abstract}
CREATE TABLE _offre (
  identifiant_O VARCHAR(20) PRIMARY KEY, 
  categorie VARCHAR(20) NOT NULL,
  denominationPro_O VARCHAR(50),
  titre VARCHAR(50) NOT NULL,
  resume VARCHAR(255) NOT NULL,
  description VARCHAR(1000) NOT NULL,
  coordTel_O VARCHAR(10) UNIQUE CHECK (coordTel_O ~ '^0\d{9}$'),
  email_O VARCHAR(50) UNIQUE CHECK (email_O ~ '^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$'),
  siteWeb VARCHAR(500),
  note FLOAT NOT NULL,
  nombreAvis INTEGER NOT NULL,
  tarifsMin FLOAT,
  alaUne BOOLEAN NOT NULL DEFAULT false,     
  enRelief BOOLEAN NOT NULL DEFAULT false,
  enligne BOOLEAN NOT NULL DEFAULT true,
  nbJourEnLigne INTEGER NOT NULL DEFAULT 0,
  dateEnLigne DATE DEFAULT NULL,
  dateHorsLigne DATE DEFAULT NULL,
  datePubli DATE NOT NULL DEFAULT CURRENT_DATE,
  dateModif DATE,                             
  nbBlackList INTEGER NOT NULL DEFAULT 0,
  identifiant_adr VARCHAR(20) REFERENCES _adresse(identifiant_adr),
  code_CP VARCHAR(20) NOT NULL REFERENCES _comptePro(code_CP),
  typeOffre VARCHAR(15) REFERENCES _type(typeOffre),
  -- CHECK ((typeOffre="Premium" AND nbBlackList >= 0 AND nbBlackList <= 3) OR (typeOffre!="Premium" AND nbBlackList = 0)),
  CONSTRAINT _offre_alaune_relief CHECK ((alaUne AND NOT enRelief) OR (NOT alaUne AND enRelief) OR (NOT alaUne AND NOT enRelief)),
  CONSTRAINT _offre_date CHECK ((dateModif IS NULL) OR (dateModif >= datePubli)),
  CONSTRAINT _offre_dateLigne CHECK ((datePubli >= dateEnLigne) OR (dateEnligne <= dateModif)),
  CONSTRAINT _offre_dateHorsLigne CHECK ((datePubli >= dateHorsLigne) OR (dateHorsLigne <= dateModif))
);

-- Table PMR (personne à mobiliter réduite)
CREATE TABLE _pmr (
  accessibilite VARCHAR(30) PRIMARY KEY
);

-- Table Accès (table de l'association _offre et _pmr)
CREATE TABLE _acces (
  identifiant_O VARCHAR(20) REFERENCES _offre(identifiant_O),
  accessibilite VARCHAR(30) REFERENCES _pmr(accessibilite),
  CONSTRAINT pk_acces PRIMARY KEY (identifiant_O,accessibilite)
);

-- Table Option
CREATE TABLE _option (
  identifiant_Opt SMALLSERIAL PRIMARY KEY,
  libelle_Opt VARCHAR(10) NOT NULL,
  prix_Opt FLOAT NOT NULL
);

-- Table Information sur l'Option (table association)
CREATE TABLE _InfoOption (
  semaineLancement_Opt DATE NOT NULL DEFAULT (DATE_TRUNC('week', CURRENT_DATE) + INTERVAL '1 week'),
  duree_Opt INTEGER NOT NULL CHECK (duree_Opt >= 1 AND duree_Opt <= 4),
  identifiant_Opt smallint REFERENCES _option(identifiant_Opt),
  identifiant_O VARCHAR(20) REFERENCES _offre(identifiant_O),
  CONSTRAINT pk_infooption PRIMARY KEY (identifiant_O, semaineLancement_Opt)
);

-- Table Type de repas
CREATE TABLE _typeRepas (
  typeRepas VARCHAR(20) PRIMARY KEY, 
  CHECK (typeRepas IN ('Petit-déjeuner', 'Brunch', 'Déjeuner', 'Dîner', 'Boissons'))
);

-- Table Image
CREATE TABLE _image (
  urlImg VARCHAR(500) PRIMARY KEY
);

-- Table Offre de Restaurant
CREATE TABLE _offreRestaurant (
  identifiant_OR VARCHAR(20) PRIMARY KEY REFERENCES _offre(identifiant_O),
  gammePrix VARCHAR(3) NOT NULL,
  aUnMenu BOOLEAN NOT NULL DEFAULT false,
  CHECK (gammePrix IN ('€', '€€', '€€€'))
);

-- Table Illustre (table de l'association _offre et _image)
CREATE TABLE _illustre (
  identifiant_O VARCHAR(20) REFERENCES _offre(identifiant_O),
  urlImg VARCHAR(500) REFERENCES _image(urlImg),
  CONSTRAINT pk_illustre PRIMARY KEY (identifiant_O,urlImg)
);

-- Table Servis (table de l'association _offreRestaurant et _typeRepas)
CREATE TABLE _servis (
  identifiant_OR VARCHAR(20) REFERENCES _offreRestaurant(identifiant_OR),
  typeRepas VARCHAR(20) REFERENCES _typeRepas(typeRepas),
  CONSTRAINT pk_servis PRIMARY KEY (identifiant_OR,typeRepas)
);

-- Table Possède (table de l'association _offreRestaurant et _image)
CREATE TABLE _possede (
  identifiant_OR VARCHAR(20) UNIQUE REFERENCES _offreRestaurant(identifiant_OR),
  urlMenu VARCHAR(500) REFERENCES _image(urlImg),
  CONSTRAINT pk_possede PRIMARY KEY (identifiant_OR,urlMenu)
);

-- Table Offre de Visite
CREATE TABLE _offreVisite (
  identifiant_OV VARCHAR(20) PRIMARY KEY REFERENCES _offre(identifiant_O),
  duree_Vis TIME NOT NULL,
  guidee BOOLEAN NOT NULL DEFAULT false
);

-- Table Langues
CREATE TABLE _langues (
  langue VARCHAR(20) PRIMARY KEY DEFAULT 'français'
);

-- Table Propose (table de l'association _langues et _offreVisite)
CREATE TABLE _propose (
  identifiant_OV VARCHAR(20) REFERENCES _offreVisite(identifiant_OV),
  langue VARCHAR(20) REFERENCES _langues(langue),
  CONSTRAINT pk_propose PRIMARY KEY (identifiant_OV,langue)
);

-- Table Offre de Parc d'attraction
CREATE TABLE _offreParc (
  identifiant_OP VARCHAR(20) PRIMARY KEY REFERENCES _offre(identifiant_O),
  nbAttraction INTEGER NOT NULL DEFAULT 0,
  aUnPlan BOOLEAN NOT NULL DEFAULT false
);

-- Table Représente (table de l'association _offreParc et _image)
CREATE TABLE _represente (
  identifiant_OP VARCHAR(20) UNIQUE REFERENCES _offreParc(identifiant_OP),
  urlPlan VARCHAR(500) REFERENCES _image(urlImg),
  CONSTRAINT pk_represente PRIMARY KEY (identifiant_OP,urlPlan)
);

-- Table Attraction
CREATE TABLE _attraction (
  identifiant_Attr VARCHAR(20) PRIMARY KEY, 
  nom VARCHAR(50) NOT NULL, 
  ageRequis_Attr INTEGER NOT NULL 
);

-- Table Detient (table de l'association _offreParc et _attraction)
CREATE TABLE _detient (
  identifiant_OP VARCHAR(20) REFERENCES _offreParc(identifiant_OP),
  identifiant_Attr VARCHAR(20) REFERENCES _attraction(identifiant_Attr),
  CONSTRAINT pk_detient PRIMARY KEY (identifiant_OP,identifiant_Attr)
);

-- Table Offre des Activités
CREATE TABLE _offreActivite (
  identifiant_OA VARCHAR(20) PRIMARY KEY REFERENCES _offre(identifiant_O),
  duree_Act TIME NOT NULL DEFAULT '00:00:00',
  ageRequis_Act INTEGER NOT NULL
);

-- Table Prestation
CREATE TABLE _prestation (
  identifiant_Presta VARCHAR(20) PRIMARY KEY,
  prestation VARCHAR(50) NOT NULL,
  description_P VARCHAR(500) NOT NULL
);

-- Table Inclus (table de l'association _offreActivite et _prestation)
CREATE TABLE _inclus (
  identifiant_Presta VARCHAR(20) REFERENCES _prestation(identifiant_Presta),
  identifiant_OA VARCHAR(20) REFERENCES _offreActivite(identifiant_OA),
  CONSTRAINT pk_inclus PRIMARY KEY (identifiant_Presta,identifiant_OA)
);

-- Table Offre de Spectacles
CREATE TABLE _offreSpectacle (
  identifiant_OS VARCHAR(20) PRIMARY KEY REFERENCES _offre(identifiant_O),
  duree_S TIME NOT NULL,
  capaciteAccueil INTEGER NOT NULL
);

-- Table Tag de Restaurant
CREATE TABLE _tagRestaurant (
  tagRestaurant VARCHAR(20) PRIMARY KEY
);

-- Table decritResto (table de l'association _offreRestaurant et _tagRestaurant)
CREATE TABLE _decritResto (
  tagRestaurant VARCHAR(20) REFERENCES _tagRestaurant(tagRestaurant),
  identifiant_OR VARCHAR(20) REFERENCES _offreRestaurant(identifiant_OR),
  CONSTRAINT pk_decritResto PRIMARY KEY (identifiant_OR,tagRestaurant)
);

-- Table Tag de Parc
CREATE TABLE _tagParc (
  tagParc VARCHAR(20) PRIMARY KEY
);

-- Table decritParc (table de l'association _offreParc et _tagParc)
CREATE TABLE _decritParc (
  tagParc VARCHAR(20) REFERENCES _tagParc(tagParc),
  identifiant_OP VARCHAR(20) REFERENCES _offreParc(identifiant_OP),
  CONSTRAINT pk_decritParc PRIMARY KEY (tagParc,identifiant_OP)
);

-- Table Tag de Activite
CREATE TABLE _tagActivite(
  tagActivite VARCHAR(20) PRIMARY KEY
);

-- Table decritAct (table de l'association _offreActivite et _tagActivite)
CREATE TABLE _decritAct (
  tagActivite VARCHAR(20) REFERENCES _tagActivite(tagActivite),
  identifiant_OA VARCHAR(20) REFERENCES _offreActivite(identifiant_OA),
  CONSTRAINT pk_decritAct PRIMARY KEY (identifiant_OA,tagActivite)
);

-- Table Tag de Visite
CREATE TABLE _tagVisite (
  tagVisite VARCHAR(20) PRIMARY KEY
);

-- Table decritVisite (table de l'association _offreVisite et _tagVisite)
CREATE TABLE _decritVisite (
  tagVisite VARCHAR(20) REFERENCES _tagVisite(tagVisite),
  identifiant_OV VARCHAR(20) REFERENCES _offreVisite(identifiant_OV),
  CONSTRAINT pk_decritVisite PRIMARY KEY (tagVisite,identifiant_OV)
);

-- Table Tag de Spectacle
CREATE TABLE _tagSpectacle (
  tagSpectacle VARCHAR(20) PRIMARY KEY
);

-- Table decritSpectacle (table de l'association _offreSpectacle et _tagSpectacle)
CREATE TABLE _decritSpectacle (
  tagSpectacle VARCHAR(20) REFERENCES _tagSpectacle(tagSpectacle),
  identifiant_OS VARCHAR(20) REFERENCES _offreSpectacle(identifiant_OS),
  CONSTRAINT pk_decritSpectacle PRIMARY KEY (tagSpectacle,identifiant_OS)
);

-- Table Horaires
CREATE TABLE _horaire(
  identifiant_Hor VARCHAR(20) PRIMARY KEY,
  jour VARCHAR(10),
  ouvertureMatin TIME,
  ouvertureSoir TIME,
  fermetureMatin TIME,
  fermetureSoir TIME,
  CONSTRAINT _horaire_soir CHECK (fermetureSoir >= ouvertureSoir),
  CONSTRAINT _horaire_matin CHECK (fermetureMatin >= ouvertureMatin),
  CONSTRAINT _hoaire_valeurJour CHECK (jour IN ('Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'))
);

-- Table assigner (table de l'association _offre et _horaire)
CREATE TABLE _assigner(
  identifiant_O VARCHAR(20) REFERENCES _offre(identifiant_O),
  identifiant_Hor VARCHAR(20) REFERENCES _horaire(identifiant_HOR),
  CONSTRAINT pk_assigner PRIMARY KEY (identifiant_O,identifiant_Hor)
);

-- Table Avis
CREATE TABLE _avis(
  identifiant_A VARCHAR(20) PRIMARY KEY, 
  auteur VARCHAR(50) NOT NULL REFERENCES _compteMembre(identifiant_M),
  commentaire VARCHAR(500) NOT NULL, 
  dateRedaction DATE NOT NULL DEFAULT CURRENT_DATE, 
  dateVisite DATE NOT NULL,
  typeVisite VARCHAR(20) NOT NULL CHECK (typeVisite IN ('Solo', 'Famille', 'Affaires', 'Couple', 'Amis')),
  titre_A VARCHAR(50) NOT NULL,
  aUneImage_A BOOLEAN NOT NULL DEFAULT false,
  identifiant_O VARCHAR(20) REFERENCES _offre(identifiant_O),
  estLu BOOLEAN NOT NULL DEFAULT false,
  nbSignalement INTEGER NOT NULL DEFAULT 0,
  CONSTRAINT avis_date CHECK (dateRedaction >= dateVisite),
  CONSTRAINT ak_avis UNIQUE (auteur, identifiant_O)
);

-- Table est liée (table de l'association _avis et _image)
CREATE TABLE _estliee (
  identifiant_A VARCHAR(20) REFERENCES _avis(identifiant_A),
  urlImg VARCHAR(500) REFERENCES _image(urlImg),
  CONSTRAINT pk_estliee PRIMARY KEY (identifiant_A,urlImg)
);

 -- Table ReponseAvis (table association)
CREATE TABLE _reponseAvis (
  commentaire_R VARCHAR(500) NOT NULL,
  dateRedaction DATE NOT NULL DEFAULT CURRENT_DATE,
  code_CP VARCHAR(20) REFERENCES _comptePro(code_CP),
  identifiant_A VARCHAR(20) REFERENCES _avis(identifiant_A),
  CONSTRAINT pk_reponseavis PRIMARY KEY (code_CP, identifiant_A)
);

-- Table MettrePouce (table association)
CREATE TABLE _mettrePouce (
  estPositif BOOLEAN,
  identifiant_M VARCHAR(50) REFERENCES _compteMembre(identifiant_M),
  identifiant_A VARCHAR(20) REFERENCES _avis(identifiant_A),
  CONSTRAINT pk_mettrePouce PRIMARY KEY (identifiant_M, identifiant_A)
);

-- Table Facturation (table association)
CREATE TABLE _facturation(
  identifiant_Fact VARCHAR(20) PRIMARY KEY CHECK (identifiant_Fact ~ '^FACT-\d{4}-\d+$'),
  identifiant_O VARCHAR(20) REFERENCES _offre(identifiant_O),
  code_CP VARCHAR(20) REFERENCES _comptePro(code_CP),
  montant float NOT NULL DEFAULT 0.00,
  nbJourEnLigne INTEGER NOT NULL DEFAULT 0,
  dateFacture DATE NOT NULL DEFAULT (DATE_TRUNC('month', CURRENT_DATE) + INTERVAL '1 month'),
  CONSTRAINT ak_facturation UNIQUE (identifiant_O, dateFacture)
);

-- Table Signale (table de l'association _avis et _compte)
CREATE TABLE _signale(
  code_C VARCHAR(20) REFERENCES _compte(code_C),
  identifiant_A VARCHAR(20) REFERENCES _avis(identifiant_A),
  CONSTRAINT pk_signale PRIMARY KEY (code_C, identifiant_A)
);

-- Table Utilisateur Tchatator
CREATE TABLE _TchatatorUtilisateur (
    cleAPI VARCHAR(50) PRIMARY KEY REFERENCES _compte(cleAPI),
    typeUtilisateur VARCHAR(20) NOT NULL CHECK (typeUtilisateur IN ('client','professionnel','administrateur')),
    statut VARCHAR(20) NOT NULL DEFAULT 'actif' CHECK (statut IN ('actif', 'banni', 'bloqué'))
);

-- Table Message Tchatator
CREATE TABLE _TchatatorMessage (
    identifiant_msg VARCHAR(20) PRIMARY KEY,
    message VARCHAR(1000) NOT NULL,
    expediteur VARCHAR(50) NOT NULL REFERENCES _TchatatorUtilisateur(cleAPI) ,
    destinataire VARCHAR(50) NOT NULL REFERENCES _TchatatorUtilisateur(cleAPI),
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP,
    estSupprime BOOLEAN NOT NULL DEFAULT false,
    estLu BOOLEAN NOT NULL DEFAULT false,
    CONSTRAINT ck_destinaire_expediteur CHECK (expediteur <> destinataire),
    CONSTRAINT tchatator_date CHECK (date_modification >= date_envoi)
);

/* --------------- CREATION DES VIEWS --------------- */

-- Vue Offre de restaurant
CREATE OR REPLACE VIEW offreRestaurant as
  SELECT oRest.identifiant_OR, off.denominationPro_O, off.titre, off.resume, off.description, off.coordTel_O, off.email_O, off.siteWeb, off.note, off.nombreAvis, off.tarifsMin, off.alaUne, off.enRelief, oRest.aUnMenu, off.enligne, off.datePubli, off.dateModif, off.nbBlackList, off.code_CP, off.typeOffre, oRest.gammePrix, adr.ville, adr.codePostal, adr.numRue, adr.nomRue, adr.complementAdr
  FROM _offre off
  INNER JOIN _offreRestaurant oRest ON off.identifiant_O = oRest.identifiant_OR
  NATURAL JOIN _adresse adr
;

-- Vue Offre de viste
CREATE OR REPLACE VIEW offreVisite as
  SELECT oVis.identifiant_OV, off.denominationPro_O, off.titre, off.resume, off.description, off.coordTel_O, off.email_O, off.siteWeb, off.note, off.nombreAvis, off.tarifsMin, off.alaUne, off.enRelief, off.enligne, off.datePubli, off.dateModif, off.nbBlackList, off.code_CP, off.typeOffre, oVis.duree_Vis, oVis.guidee, adr.ville, adr.codePostal, adr.numRue, adr.nomRue, adr.complementAdr
  FROM _offre off
  INNER JOIN _offreVisite oVis ON off.identifiant_O = oVis.identifiant_OV
  NATURAL JOIN _adresse adr
;

-- Vue Offre de Parc
CREATE OR REPLACE VIEW offreParc as
  SELECT oParc.identifiant_OP, off.denominationPro_O, off.titre, off.resume, off.description, off.coordTel_O, off.email_O, off.siteWeb, off.note, off.nombreAvis, off.tarifsMin, off.alaUne, off.enRelief, oParc.aUnPlan, off.enligne, off.datePubli, off.dateModif, off.nbBlackList, off.code_CP, off.typeOffre, oParc.nbAttraction, adr.ville, adr.codePostal, adr.numRue, adr.nomRue, adr.complementAdr
  FROM _offre off
  INNER JOIN _offreParc oParc ON off.identifiant_O = oParc.identifiant_OP
  NATURAL JOIN _adresse adr
;

-- Vue Offre de Spectacle
CREATE OR REPLACE VIEW offreSpectacle as
  SELECT oSpec.identifiant_OS, off.denominationPro_O, off.titre, off.resume, off.description, off.coordTel_O, off.email_O, off.siteWeb, off.note, off.nombreAvis, off.tarifsMin, off.alaUne, off.enRelief, off.enligne, off.datePubli, off.dateModif, off.nbBlackList, off.code_CP, off.typeOffre, oSpec.duree_S, oSpec.capaciteAccueil, adr.ville, adr.codePostal, adr.numRue, adr.nomRue, adr.complementAdr
  FROM _offre off
  INNER JOIN _offreSpectacle oSpec ON off.identifiant_O = oSpec.identifiant_OS
  NATURAL JOIN _adresse adr
;

-- Vue Offre de Activité
CREATE OR REPLACE VIEW offreActivite as
  SELECT oAct.identifiant_OA, off.denominationPro_O, off.titre, off.resume, off.description, off.coordTel_O, off.email_O, off.siteWeb, off.note, off.nombreAvis, off.tarifsMin, off.alaUne, off.enRelief, off.enligne, off.datePubli, off.dateModif, off.nbBlackList, off.code_CP, off.typeOffre, oAct.duree_Act, oAct.ageRequis_Act, adr.ville, adr.codePostal, adr.numRue, adr.nomRue, adr.complementAdr
  FROM _offre off
  INNER JOIN _offreActivite oAct ON off.identifiant_O = oAct.identifiant_OA
  NATURAL JOIN _adresse adr
;

-- Vue Compte membre
CREATE OR REPLACE VIEW compteMembre as
  SELECT cMem.identifiant_M, cpt.motDePasse_C, cpt.nom_C, cpt.prenom_C, cpt.tel_C, cpt.email_C, cMem.pseudo, adr.ville, adr.codePostal, adr.numRue, adr.nomRue, adr.complementAdr
  FROM _compte cpt
  INNER JOIN _compteMembre cMem ON cpt.code_C = cMem.identifiant_M
  NATURAL JOIN _adresse adr
;

-- Vue Compte Professionnel public
CREATE OR REPLACE VIEW proPublic as
  SELECT proPub.code_CPPU, cpt.motDePasse_C, cpt.nom_C, cpt.prenom_C, cpt.tel_C, cpt.email_C, cPro.denomination, adr.ville, adr.codePostal, adr.numRue, adr.nomRue, adr.complementAdr
  FROM _compte cpt
  INNER JOIN _comptePro cPro ON cpt.code_C = cPro.code_CP
  INNER JOIN _proPublic proPub ON cPro.code_CP = proPub.code_CPPU
  NATURAL JOIN _adresse adr
;

-- Vue Compte Professionnel privé
CREATE OR REPLACE VIEW proPrive as
  SELECT proPri.code_CPPR, cpt.motDePasse_C, cpt.nom_C, cpt.prenom_C, cpt.tel_C, cpt.email_C, cPro.denomination, proPri.SIREN, proPri.IBAN, proPri.BIC, proPri.mandatSEPA, adr.ville, adr.codePostal, adr.numRue, adr.nomRue, adr.complementAdr
  FROM _compte cpt
  INNER JOIN _comptePro cPro ON cpt.code_C = cPro.code_CP
  INNER JOIN _proPrive proPri ON cPro.code_CP = proPri.code_CPPR
  NATURAL JOIN _adresse adr
;

-- Vue assigner (table de l'association _offre et _horaire)
CREATE OR REPLACE VIEW assigner as
  SELECT ass.identifiant_O, hor.* FROM _assigner ass
  INNER JOIN _horaire hor ON ass.identifiant_HOR = hor.identifiant_HOR
;

-- Vue _detient (table de l'association _offreParc et _attraction)
CREATE OR REPLACE VIEW detient as
  SELECT det.*, att.nom, att.ageRequis_Attr FROM _detient det
  INNER JOIN _attraction att ON det.identifiant_Attr = att.identifiant_Attr
;

-- Vue _inclus (table de l'association _offreActivite et _prestation)
CREATE OR REPLACE VIEW inclus as
  SELECT inc.*, presta.prestation, presta.description_P  FROM _inclus inc
  INNER JOIN _prestation presta ON inc.identifiant_Presta = presta.identifiant_Presta
;

-- Vue _avis
CREATE OR REPLACE VIEW avis as
  SELECT auteur, commentaire, dateVisite, typeVisite, titre_A, identifiant_O, aUneImage_A, estLu FROM _avis
;

-- Vue _reponseAvis
CREATE OR REPLACE VIEW reponseAvis as
  SELECT commentaire_R, code_CP, identifiant_A FROM _reponseAvis
;

-- Vue _mettrePouce (table association)
CREATE OR REPLACE VIEW mettrePouce as
  SELECT * FROM _mettrePouce 
;

-- Vue _facturation (table association)
CREATE OR REPLACE VIEW facturation as
  SELECT fact.identifiant_Fact, fact.identifiant_O FROM _facturation fact
;
