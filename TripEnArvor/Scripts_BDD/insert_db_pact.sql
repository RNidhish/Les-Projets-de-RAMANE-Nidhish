set schema 'pact';

/* --------------- CREATION DE SEQUENCE --------------- */
-- Permet de générer et d'incremente automatique une id 

CREATE SEQUENCE IF NOT EXISTS idC_seq START 1;      -- increment pour compte
CREATE SEQUENCE IF NOT EXISTS idAdr_seq START 1;    -- increment pour adresse
CREATE SEQUENCE IF NOT EXISTS idOff_seq START 1;    -- increment pour offre
CREATE SEQUENCE IF NOT EXISTS idHor_seq START 1;    -- increment pour horaire
CREATE SEQUENCE IF NOT EXISTS idAttr_seq START 1;   -- increment pour attraction
CREATE SEQUENCE IF NOT EXISTS idPresta_seq START 1; -- increment pour prestation
CREATE SEQUENCE IF NOT EXISTS idAvis_seq START 1;   -- increment pour avis
CREATE SEQUENCE IF NOT EXISTS idFact_seq START 1;   -- increment pour facturation
CREATE SEQUENCE IF NOT EXISTS idMsg_seq START 1;   -- increment pour tachatormessage

/* --------------- PEUPLEMENT DES TABLES --------------- */

-- INSERT Table Adresse
-- (sans numero de rue)
INSERT INTO _adresse (identifiant_adr, ville, codePostal, nomRue, complementAdr) 
              VALUES (CONCAT('ADR-',nextval('idAdr_seq')), 'PARIS', 75000, 'Rue de la Paix', '1'),
                     (CONCAT('ADR-',nextval('idAdr_seq')), 'PARIS', 75000, 'Rue de la Paix', '2')
;
-- (avec tous les colonne)
INSERT INTO _adresse (identifiant_adr, ville, codePostal, numRue, nomRue, complementAdr) 
              VALUES (CONCAT('ADR-',nextval('idAdr_seq')), 'LANNION', 56000, 28, 'rue Porzo', 'Studio 1')                  
;

-- (sans numero de rue et complement d'adresse)
INSERT INTO _adresse (identifiant_adr, ville, codePostal, nomRue) 
              VALUES (CONCAT('ADR-',nextval('idAdr_seq')), 'TROUVILLE', 14000, 'cite des jardin'),
                     (CONCAT('ADR-',nextval('idAdr_seq')), 'CREDIN', 56000, '2 rue porzo'),
                     (CONCAT('ADR-',nextval('idAdr_seq')), 'PLEUMEUR-BODOU', 22560, 'Parc du Radôme')
;
-- (sans complement d'adresse)
INSERT INTO _adresse (identifiant_adr, ville, codePostal, numRue, nomRue) 
              VALUES (CONCAT('ADR-',nextval('idAdr_seq')), 'ROSPEZ', 22300, 29, 'Route de Tréguier'),
                     (CONCAT('ADR-',nextval('idAdr_seq')), 'LANNION', 22300, 3, 'Allée des Soupirs')

;


-- INSERT Table Compte {Abstract}
INSERT INTO _compte (code_C, motDePasse_C, nom_C, prenom_C, tel_C, email_C, identifiant_adr, cptMembre,cleAPI)
              VALUES (CONCAT('COMPTE-',nextval('idC_seq')), '$2y$10$l2UjK7.nm93dCAaRmWHLXOxv.PNineO0LayglvrrR1E51GssI4K8.', 'DUPONT', 'Jean', '+33612345678', 'rdlnk@example.com','ADR-1', TRUE,'12345-abcde-67890-fghij'),
                     (CONCAT('COMPTE-',nextval('idC_seq')), '$2y$10$F5wJdMmppwHFHSVpw.RnjOki7ZIJbnmIN2nHtkXhLyjK/JLZyqHwK', 'PERIAUT', 'Baptiste', '+33632154687', 'bp@gmail.com','ADR-5', true,'a1b2c3d4-e5f6-7890-ghij-klmnopqrst'),
                     (CONCAT('COMPTE-',nextval('idC_seq')), '$2y$10$YDMdPkYR0IiPkVeK8KrYM.6ZQQXsjDnj9xC9jC46Roi9Hc0SunPNy', 'CORTEZ', 'Matheo', '+33626745867', 'mc@gmail.com','ADR-2', TRUE,'xyz-98765-abc-43210-defgh'),
                     (CONCAT('COMPTE-',nextval('idC_seq')), '$2y$10$3k/Cn6SW6qWkss1Hoo9OWOD5GrHlhiudnoI./9hoPyflm6Rg1afta', 'PERIAUT', 'Alexis', '+33712345678', 'ap@gmail.com', 'ADR-4', True,'qwerty-12345-asdfg-67890-zxcvb'),
                     (CONCAT('COMPTE-',nextval('idC_seq')), '$2y$10$G7d0rYtmMpOBgjZaavHxpuBCcNGIeEXy9z3rOyPYfp/JCKIc80BBO', 'ROUGE', 'Croix', '+33363709289', 'contact@rouge.com','ADR-3', FALSE,'1a2b3c4d5e6f7g8h9i0j'),
                     (CONCAT('COMPTE-',nextval('idC_seq')), '$2y$10$UI.gXCo4ZUR6SwaLLXv4JO4nfJRcUUwrCoCiwcq657QN2PIYgGl.i', 'BLANCHE', 'Ville','+33698360428', 'contact@la-ville-blanche.com','ADR-3', FALSE,'apikey-1111-2222-3333-4444'),
                     (CONCAT('COMPTE-',nextval('idC_seq')), '$2y$10$AEro4WKnKN.lYgXCEt.RoOpjQBwro8hrGdEGHgA1sDpcE8B0rSmpC', 'FERNAND', 'Jerôme', '+33236960428', 'contact@Jerome.com','ADR-3', FALSE,'token-abc123-def456-ghi789'),
                     (CONCAT('COMPTE-',nextval('idC_seq')), '$2y$10$PTTx3gt.EsREd.o1wpVNqOf1OEtlLGC7Nuti512e.94UAAcbnMOha', 'PINSON', 'Agnès', '+33239450482', 'contact@planetekayak.com','ADR-7', FALSE,'key-1234-5678-9012-3456'),
                     (CONCAT('COMPTE-',nextval('idC_seq')), '$2y$10$P6sY2oO.jSI6tCfaFZ5.c.IVLgnND2UFeXES5dMalm7YMW1iknLQG', 'LE BIHAN', 'Paul', '+33986270428', 'contact@lannion.com','ADR-8', FALSE,'secret-9876-5432-1098-7654'),
                     (CONCAT('COMPTE-',nextval('idC_seq')), '$2y$10$mSxLFr1iarIK6wTCtVeU9OtW6L9LALqOa7QkEpqBLfU76AGby1zzq', 'ASTERIX', 'Village', '+33296370428', 'contact@asterix.com','ADR-3', FALSE,'api-xyz-1234-5678-90ab-cdef')
;           
INSERT INTO _compte (code_C, motDePasse_C, nom_C, prenom_C, cptMembre,cleAPI)
              VALUES ('COMPTE-0', 'Anonyme', 'Anonyme', 'Anonyme', TRUE,'key-1a2b3c4d5e6f7g8h9i0j');

-- INSERT Table Compte Membre
INSERT INTO _compteMembre (identifiant_M, pseudo)
              VALUES ('COMPTE-1', 'LeBeurre22'),
                     ('COMPTE-2', 'Binkling'),
                     ('COMPTE-3', 'Loco'),
                     ('COMPTE-4', 'Phillipe Etchebest'),
                     ('COMPTE-0', 'Anonyme')
;


-- INSERT Table Compte Pro
INSERT INTO _comptePro (code_CP, denomination)
              VALUES ('COMPTE-6', 'SARL La Ville Blanche'),
                     ('COMPTE-8', 'Planète Kayak'),
                     ('COMPTE-9', 'Mairie de Lannion'),
                     ('COMPTE-10', 'Le village gaulois'),
                     ('COMPTE-5', 'Restos du coeur'), 
                     ('COMPTE-7', 'Campehole')
;


-- INSERT Table Compte professionnel privée
INSERT INTO _proPrive (code_CPPR, SIREN, IBAN, BIC, mandatSEPA)
              VALUES ('COMPTE-6', 384552014, 'FR7630001007941234567890185', 'CMCIFRPP', false),   -- La Ville Blanche
                     ('COMPTE-8', 519495882, 'FR7630004000031234567890143', 'CRLYFRPPXXX', true), -- Planète Kayak
                     ('COMPTE-9', 493290506, 'FR7630006000011234567890189', 'CMCIFR2A', true),    -- Mairie de Lannion
                     ('COMPTE-10', 362521879, 'FR7610107001011234567890129', 'CMCIFR2A', false)
;


-- INSERT Table Compte professionnel public
INSERT INTO _proPublic (code_CPPU)
              VALUES ('COMPTE-5'), 
                     ('COMPTE-7')
;


-- INSERT Table Type d'offre
INSERT INTO _type(typeOffre,prix_Type)
              VALUES ('Premium', 3.34 ),
                     ('Standard', 1.67),
                     ('Gratuite', 0)
;


-- INSERT Table Offre {Abstract}
-- (sans date de modification)
INSERT INTO _offre (identifiant_O, categorie, denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, nbJourEnLigne, dateEnligne, dateHorsLigne, datePubli, nbBlackList, identifiant_adr, code_CP, typeOffre)
              VALUES (CONCAT('OFFRE-',nextval('idOff_seq')), 'Restaurant', 'SARL La Ville Blanche', 'La Ville Blanche',
                     'La Ville Blanche, en plein cœur du Trégor, non loin de la côte de Granit Rose vous accueille pour le plaisir des papilles. ',
                     'Ce petit corps de ferme repris par la famille Jaguin est devenu au fil du temps une Maison de renom. D''aventures en aventures, la passion de cette cuisine s''est maintenant transmise, des souvenirs et des moments se sont déroulés dans cette Maison symbolique de Bretagne. Gorgé d''histoire, venez continuer de l''écrire avec Maud et Yvan Guglielmetti.',
              '0296370428',
              'contact@la-ville-blanche.com',
              'https://la-ville-blanche.com/',
              4.5, 753, 26.0, 
              FALSE, TRUE, TRUE, 15, '2022-01-01', NULL,
              '2022-01-01',
              3, 
              'ADR-7', 
              'COMPTE-6', 'Premium')
;
-- (avec date de modification)
INSERT INTO _offre (identifiant_O, categorie, denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, nbJourEnLigne, dateEnligne, dateHorsLigne, datePubli, dateModif, nbBlackList, identifiant_adr, code_CP, typeOffre)
              VALUES (CONCAT('OFFRE-',nextval('idOff_seq')), 'Activité', 'Planète Kayak', 'Qui m''aime me suive',
                 'Montrer que l''on peut réaliser localement de belles balades à vélo, en empruntant de petites routes tranquilles et sans trop de montées',
                 'Les sorties sont volontairement limitées entre 15 km et 20 km pour permettre à un large public familial de se joindre à nous. A partir de 6 ou 7 ans, un enfant à l''aise sur son vélo, peut en général parcourir une telle distance sans problème : le rythme est suffisamment lent (adapté aux plus faibles), avec des pauses, et le fait d''être en groupe est en général un bon stimulant pour les enfants ... et les plus grands ! Les plus jeunes peuvent aussi participer en charrette, sur un siège vélo ou bien avec une barre de traction. ',
              '0272986482','contact@planetekayak.com', 'http://planetekayak.com/', 
              4, 753, 0, 
              FALSE, FALSE, TRUE, 8, '2023-05-05',  NULL,
              '2023-02-05', '2023-05-05', 
              0, 
              'ADR-8', 
              'COMPTE-8', 'Premium'),

              (CONCAT('OFFRE-',nextval('idOff_seq')), 'Visite', ' Mairie de Lannion', 'Découverte du centre-ville historique de Lannion', 
              'Découvrez l''archipel des Sept-Îles, la plus grande réserve ornithologique de France, à bord d''une vedette ou d''un bateau de la Ligue de Protection des Oiseaux',
              'Les Vedettes des 7 Iles proposent des excursions et des visites commentées vers l''archipel des Sept-Iles, au départ de Perros-Guirec. Le site est protégé et l''accès aux îles réglementé, mais vous pourrez néanmoins fouler le sol de l''Île-aux-Moines et admirer les autres îles depuis le bateau. Les 7 îles sont un véritable sanctuaire pour les oiseaux marins, notamment les goélands, les fous de Bassan et les macareux.',
              '0296466422', 'contact@visitelannion.com', 'http://lannion.com/', 
              5, 753, 0, 
              TRUE, FALSE, TRUE, 1, '2023-09-01', NULL,
              '2023-09-01', '2023-09-02', 
              0, 
              'ADR-8', 
              'COMPTE-9', 'Standard'),

              (CONCAT('OFFRE-',nextval('idOff_seq')), 'Spectacle', 'La Magie des arbres', 'La Magie des arbres',
              'Sur le site exceptionnel de la plage de Tourony, au cœur de la côte de Granit rose, ce festival concert son et lumière se déroule dans les arbres les 26 et 27 août.',
              'Venez découvrir la Magie des arbres dans ce site exceptionnel de la côte de Granit rose : première partie musicale autour du Bagad de Perros-Guirec, puis, à la nuit tombée, assistez au son et lumière avec la projection sur des voiles de grands mâts tendues dans les arbres. Ce spectacle mêlant effets pyrotechniques, lumières et musique, vous entraînera dans un univers exceptionnel.',
              '0239450482','arbre@gmail.com', 'http://lannion.com/',
              3.5, 753, 5,
              FALSE, FALSE, FALSE, 2, NULL, '2024-11-02',
              '2023-07-15', '2024-11-02',
              0,
              'ADR-8',
              'COMPTE-9', 'Standard'),

              (CONCAT('OFFRE-',nextval('idOff_seq')), 'Parc d''attractions', 'Le Village Gaulois', 'Un Village Gaulois pour l''Afrique',
              'Un lieu magique pour s''évader, s''amuser, s''instruire en famille ou entre amis.',
              'Les visiteurs de ce parc d''attractions sont accueillis par des personnes de tous coeurs...',
              '0296918395', 'contact@asterix.com', 'https://www.levillagegaulois.org/php/home.php',
              4.5, 753, 0,
              FALSE, FALSE, TRUE, 3, '2024-11-09', '2024-11-03',
              '2021-06-15', '2024-11-09',
              2,
              'ADR-6',
              'COMPTE-10', 'Premium')
;
-- (sans date de modification)
INSERT INTO _offre (identifiant_O, categorie, denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, nbJourEnLigne, dateEnligne, dateHorsLigne, datePubli, nbBlackList, identifiant_adr, code_CP, typeOffre)
              VALUES (CONCAT('OFFRE-',nextval('idOff_seq')), 'Restaurant', 'LES RESTOS DU CŒUR CÔTES D''ARMOR', 'Les restaurants du coeur, Les relais du coeur',
                     'Depuis la création de l''association par Coluche en 1985, des dizaines de milliers de bénévoles des Restos du Cœur luttent contre la pauvreté et l''exclusion sous toutes ses formes.',
                     'Ateliers et jardins d''insertion, accès au logement et hébergements d''urgence, maraudes, camions et points repas chauds, Restos bébés du Cœur, départs en vacances, accès à la culture et aux loisirs, ateliers d''accompagnement scolaire et de lutte contre l''illettrisme, actions d''inclusion numérique, conseils budgétaires, accès à la justice et aux droits, soutien à la recherche d''emploi (SRE) et microcrédit personnel, etc.',
              '0296472618',
              'contact@rouge.com',
              'https://ad22.restosducoeur.org/centres-departementaux/centre-de-lannion/',
              4.5, 1806, 0, 
              FALSE, TRUE, TRUE, 24, '2022-01-01', NULL,
              '2022-01-01',
              0, 
              'ADR-3', 
              'COMPTE-5', 'Gratuite')
;


-- INSERT Table PMR
INSERT INTO _pmr (accessibilite)
              VALUES ('Rampe d''accès'),
                     ('Ascenseur'),
                     ('Place handicape')
;


--INSERT Table acces (table de l'association _offre et _pmr)
INSERT INTO _acces(identifiant_O, accessibilite)
              VALUES ('OFFRE-2', 'Rampe d''accès'),
                     ('OFFRE-2', 'Ascenseur'),
                     ('OFFRE-1', 'Place handicape')
;

-- INSERT Table option                  
INSERT INTO _option (libelle_Opt, prix_Opt)
              VALUES ('En relief', 8.34),
                     ('À la une', 16.68)
;

-- INSERT Table Information sur l'Option (table association)
INSERT INTO _InfoOption (semaineLancement_Opt, duree_Opt, identifiant_Opt, identifiant_O)
              VALUES ('2024-10-21', 1, 2, 'OFFRE-3'),
                     ('2023-12-18', 4, 1, 'OFFRE-3'),
                     ('2024-11-04', 1, 1, 'OFFRE-1'),
                     ('2024-11-18', 1, 2, 'OFFRE-1')
;
-- (sans semaine de lancement)
INSERT INTO _InfoOption (duree_Opt, identifiant_Opt, identifiant_O)
              VALUES (2, 1, 'OFFRE-1')
;

-- INSERT Table Type de repas
INSERT INTO _typeRepas (typeRepas)
              VALUES ('Petit-déjeuner'),
                     ('Brunch'),
                     ('Déjeuner'),
                     ('Dîner'),
                     ('Boissons')
;


-- INSERT Table Offre de restaurant
INSERT INTO _offreRestaurant (identifiant_OR, gammePrix, aUnMenu)
              VALUES ('OFFRE-1', '€€€', true),
                     ('OFFRE-6', '€€', false)
;


-- INSERT Table Image
INSERT INTO _image(urlImg)
              VALUES ('https://images.ctfassets.net/hrltx12pl8hq/28ECAQiPJZ78hxatLTa7Ts/2f695d869736ae3b0de3e56ceaca3958/free-nature-images.jpg?fit=fill&w=1200&h=630'),
                     ('https://planetekayak.fr/wp-content/uploads/2016/08/P6130152-Planete-Kayak-510x382.jpg'),
                     ('https://benoit-zamparini.fr/wp-content/uploads/2018/01/PLAN-parc-magic-park-land.jpg'),
                     ('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTy5ka8ZT2kffMVNjiA-NAaJSC_LnUCeNsySw&s'),
                     ('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSPj2elWaBMfN6KgRYUep2FnlkBaydRTZVufQ&s'),
                     ('https://parcduradome.com/wp-content/uploads/2023/02/illustration_parc-768x453.jpg'),
                     ('https://img.freepik.com/vecteurs-libre/menu-restaurant-moderne-pour-restauration-rapide_52683-48982.jpg'),
                     ('https://cdn.eat-list.fr/establishment/menu/gallery_menu/22300-rospez/la-ville-blanche_77330_b8c.jpg'),
                     ('https://media.istockphoto.com/id/1500576147/fr/vectoriel/menu-universel-templates_06.jpg?s=612x612&w=0&k=20&c=qB3eMSJhLIuPP3lrEM9iGNOXN-kzohXbllc6S0Tx6yw='),
                     ('https://edit.org/img/blog/fpm-carte-menu-francais-grise-editable-plats.webp'),
                     ('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS3AwT9kHcs1qS5AgVaThgSolEGxStXGUwmMw&s'),
                     ('https://www.lannion.bzh/images/2023/th-320x240-logo_restos_du_coeur_ad_22_cotes_armor_classique.png'),
                     ('https://www.sekoiacity.fr/wp-content/uploads/2019/12/sekoia-city-arbre.jpg'),
                     ('https://www.cotesdarmor.com/uploads/2020/11/Perros-guirec_2006-06_ile-aux-moines_guillaume-lecuillier.jpg'),
                     ('https://static.actu.fr/uploads/2022/03/dd9206ff0a326c1a206ff0a3285a20v-960x640.jpg'),
                     ('https://api.cloudly.space/resize/cropratio/360/360/75/aHR0cHM6Ly9jZHQyMi5tZWRpYS50b3VyaW5zb2Z0LmV1L3VwbG9hZC9MYS1WaWxsZS1CbGFuY2hlLS00LS5qcGc=/image.webp'),
                     ('https://www.baiedesaintbrieuc.com/wp-content/uploads/2022/07/velo-06-23-5-1840x880-1693838957.jpg')
;   


-- INSERT Table Illustre (table de l'association _offre et _image)
INSERT INTO _illustre(identifiant_O,urlImg)
              VALUES ('OFFRE-2', 'https://www.baiedesaintbrieuc.com/wp-content/uploads/2022/07/velo-06-23-5-1840x880-1693838957.jpg'),
                     ('OFFRE-4', 'https://www.sekoiacity.fr/wp-content/uploads/2019/12/sekoia-city-arbre.jpg'),
                     ('OFFRE-5', 'https://parcduradome.com/wp-content/uploads/2023/02/illustration_parc-768x453.jpg'),
                     ('OFFRE-6', 'https://www.lannion.bzh/images/2023/th-320x240-logo_restos_du_coeur_ad_22_cotes_armor_classique.png'),
                     ('OFFRE-3', 'https://www.cotesdarmor.com/uploads/2020/11/Perros-guirec_2006-06_ile-aux-moines_guillaume-lecuillier.jpg'),
                     ('OFFRE-1', 'https://static.actu.fr/uploads/2022/03/dd9206ff0a326c1a206ff0a3285a20v-960x640.jpg')
;


-- INSERT Table Servis (table de l'association _offreRestaurant et _typeRepas)
INSERT INTO _servis(identifiant_OR, typeRepas)
              VALUES ('OFFRE-1', 'Petit-déjeuner'),
                     ('OFFRE-1', 'Brunch'),
                     ('OFFRE-1', 'Déjeuner')
;


-- INSERT Table Possede (table de l'association _offreRestaurant et _image)
INSERT INTO _possede(identifiant_OR,urlMenu)
              VALUES ('OFFRE-1','https://cdn.eat-list.fr/establishment/menu/gallery_menu/22300-rospez/la-ville-blanche_77330_b8c.jpg')
;


-- INSERT Table Offre de Visite
INSERT INTO _offreVisite (identifiant_OV, duree_Vis, guidee)
              VALUES ('OFFRE-3', '00:30:00', true)
;


-- INSERT Table Langue
INSERT INTO _langues (langue)
              VALUES ('Français'),
                     ('Anglais'),
                     ('Espagnol'),
                     ('Breton'),
                     ('Allemand')
;


-- INSERT Table Propose (table de l'association _langues et _offreVisite)
INSERT INTO _propose(identifiant_OV,langue)
              VALUES ('OFFRE-3','Français'),
                     ('OFFRE-3','Anglais')
;


-- INSERT Table Offre de Parc d'attraction
INSERT INTO _offreParc (identifiant_OP,  nbAttraction, aUnPlan)
              VALUES ('OFFRE-5', 3, true)
;


--INSERT Table Représente (table de l'association _offreParc et _image)
INSERT INTO _represente(identifiant_OP,urlPlan)
              VALUES ('OFFRE-5','https://parcduradome.com/wp-content/uploads/2023/02/illustration_parc-768x453.jpg')
;


-- INSERT Table Attraction
INSERT INTO _attraction(identifiant_Attr, nom, ageRequis_Attr)
              VALUES (CONCAT('ATTR-',nextval('idAttr_seq')), 'Le bateau infernal', 12),
                     (CONCAT('ATTR-',nextval('idAttr_seq')), 'Mont Blanc', 3),
                     (CONCAT('ATTR-',nextval('idAttr_seq')), 'Le pont de la mer', 6),
                     (CONCAT('ATTR-',nextval('idAttr_seq')), 'Osiris', 8)
;


-- INSERT Table Detient (table de l'association _offreParc et _attraction)
INSERT INTO _detient(identifiant_OP, identifiant_Attr)
              VALUES ('OFFRE-5', 'ATTR-1'),
                     ('OFFRE-5', 'ATTR-2')
;


-- INSERT Table Offre des Activités
INSERT INTO _offreActivite (identifiant_OA, duree_Act, ageRequis_Act)
              VALUES ('OFFRE-2', '06:00:00', 12)
;


-- INSERT Table Prestation
INSERT INTO _prestation (identifiant_Presta, prestation, description_P)
              VALUES (CONCAT('PRESTA-',nextval('idPresta_seq')), 'Déjeuner sandwich', 'Inclus un sandwich et une boisson'),
                     (CONCAT('PRESTA-',nextval('idPresta_seq')), 'Encadrant', 'Un encadrement est inclue pour les enfant'),
                     (CONCAT('PRESTA-',nextval('idPresta_seq')), 'Kit de crevaison ', 'Un kit de crevaison est inclue pour l''activité')
;

--INSERT Table Inclus (table de l'association _offreActivite et _prestation)
INSERT INTO _inclus(identifiant_Presta, identifiant_OA)
              VALUES ('PRESTA-1','OFFRE-2'),
                     ('PRESTA-2','OFFRE-2')
;


-- INSERT Table Offre de Spectacles
INSERT INTO _offreSpectacle (identifiant_OS, duree_S, capaciteAccueil)
              VALUES ('OFFRE-4', '01:30:00', 300)
;


-- INSERTE Table Tag de Restaurant
INSERT INTO _tagRestaurant (tagRestaurant)
              VALUES ('Française'),               -- Offre 1
                     ('Gastronomique'),           -- Offre 1
                     ('Fruits de mer'),           -- Offre 2
                     ('Asiatique'),               -- Offre 3
                     ('Restauration rapide')     -- Offre 6
;


--INSERT Table DecritResto (table de l'association _offreRestaurant et _tagRestaurant)
INSERT INTO _decritResto(tagRestaurant,identifiant_OR)
              VALUES ('Française', 'OFFRE-1'),
                     ('Gastronomique', 'OFFRE-1'),
                     ('Française', 'OFFRE-6'),
                     ('Restauration rapide', 'OFFRE-6')
;


-- INSERT Table Tag de Parc
INSERT INTO _tagParc (tagParc)
              VALUES ('Patrimoine'),              -- Offre 15
                     ('Exposition'),              -- Offre 15
                     ('Sport'),                   -- Offre 16
                     ('Nautique'),                -- Offre 18
                     ('Nature'),                  -- Offre 19
                     ('Historique')
;


--INSERT Table DecritParc (table de l'association _offreParc et _tagParc)
INSERT INTO _decritParc(tagParc,identifiant_OP)
              VALUES ('Patrimoine', 'OFFRE-5'),
                     ('Historique', 'OFFRE-5')
;


-- INSERT Table Tag de Activite
INSERT INTO _tagActivite (tagActivite)
              VALUES ('Sport'),                   -- Offre 4
                     ('Plein air'),               -- Offre 4
                     ('Famille'),                 -- Offre 4
                     ('Musée')                    -- Offre 9
;


--INSERT Table DecritAct (table de l'association _offreActivite et _tagActivite)
INSERT INTO _decritAct(tagActivite,identifiant_OA)
              VALUES ('Sport', 'OFFRE-2'),
                     ('Plein air', 'OFFRE-2'),
                     ('Famille', 'OFFRE-2')
;


-- INSERT Table Tag de Visite
INSERT INTO _tagVisite (tagVisite)
              VALUES ('Nature'),                   -- Offre 5
                     ('Plein air'),                -- Offre 5
                     ('Famille'),                  -- Offre 5
                     ('Nautique'),                 -- Offre 5
                     ('Atelier'),                  -- Offre 7
                     ('Urbain'),                   -- Offre 13
                     ('Culturel')                  -- Offre 14
;


--INSERT Table DecriVisite (table de l'association _offreVisite et _tagVisite)
INSERT INTO _decritVisite(tagVisite,identifiant_OV)
              VALUES ('Nature', 'OFFRE-3'),
                     ('Plein air', 'OFFRE-3'),
                     ('Nautique', 'OFFRE-3'),
                     ('Famille', 'OFFRE-3')
;


-- INSERT Table Tag de Spectacle
INSERT INTO _tagSpectacle (tagSpectacle)
              VALUES ('Son et lumière'),           -- Offre 8
                     ('Musique'),                  -- Offre 8
                     ('Plein air'),                -- Offre 8
                     ('Famille'),                  -- Offre 8
                     ('Culture'),                  -- Offre 8
                     ('Nature')                    -- Offre 10
;


--INSERT Table DecriVisite (table de l'association _offreSpectacle et _tagSpectacle)
INSERT INTO _decritSpectacle(tagSpectacle,identifiant_OS)
              VALUES ('Son et lumière', 'OFFRE-4'),
                     ('Musique', 'OFFRE-4'),
                     ('Plein air', 'OFFRE-4'),
                     ('Famille', 'OFFRE-4'),
                     ('Culture', 'OFFRE-4')
;


-- INSERT Table Horaire
INSERT INTO _horaire(identifiant_HOR, jour, ouvertureMatin, ouvertureSoir, fermetureMatin, fermetureSoir)
              VALUES (CONCAT('HOR-',nextval('idHor_seq')), 'Lundi', '09:00:00', '18:00:00', '13:30:00', '23:30:00'),
                     (CONCAT('HOR-',nextval('idHor_seq')), 'Mardi', '09:00:00', '16:00:00', '12:30:00', '23:30:00'),
                     (CONCAT('HOR-',nextval('idHor_seq')), 'Mercredi', '09:00:00', '16:00:00', '12:00:00', '22:30:00'),
                     (CONCAT('HOR-',nextval('idHor_seq')), 'Jeudi', '09:00:00', '13:30:00', '12:00:00', '17:30:00'),
                     (CONCAT('HOR-',nextval('idHor_seq')), 'Vendredi', '09:00:00', '13:30:00', '12:00:00', '17:30:00'),
                     (CONCAT('HOR-',nextval('idHor_seq')), 'Samedi', '09:00:00', '13:30:00', '12:00:00', '17:30:00'),
                     (CONCAT('HOR-',nextval('idHor_seq')), 'Dimanche', '09:00:00', '13:30:00', '12:00:00', '17:30:00'),
                     (CONCAT('HOR-',nextval('idHor_seq')), 'Lundi', '09:00:00', '18:00:00', '13:30:00', '23:30:00')
;


--INSERT Table assigner (table de l'association _offre et _horaire)
INSERT INTO _assigner(identifiant_O, identifiant_HOR)
              VALUES ('OFFRE-1','HOR-1'),
                     ('OFFRE-1','HOR-2'),
                     ('OFFRE-1','HOR-3'),
                     ('OFFRE-1','HOR-4'),
                     ('OFFRE-2','HOR-5'),
                     ('OFFRE-2','HOR-6'),
                     ('OFFRE-2','HOR-7'),
                     ('OFFRE-3','HOR-8')
;

--INSERT Table avis 
-- (sans estLu)
INSERT INTO _avis(identifiant_A, auteur, commentaire, dateRedaction, dateVisite, typeVisite, titre_A, identifiant_O, aUneImage_A)
              VALUES (CONCAT('AVIS-',nextval('idAvis_seq')), 'COMPTE-1', 'Manque de beurre dans les plats','2024-10-21','2024-10-19','Solo','Plus de beurre !' , 'OFFRE-1', true),
                     (CONCAT('AVIS-',nextval('idAvis_seq')), 'COMPTE-3', 'UN RESTO DE MERDE NE MERITE MÊME PAS D''EXISTER!','2024-07-16','2024-07-12','Solo','NUUUUULLLLLL', 'OFFRE-1', false),
                     (CONCAT('AVIS-',nextval('idAvis_seq')), 'COMPTE-4', 'Pas le meilleure mais matière à sameliorer','2022-11-01','2022-10-27','Affaires','Plutot bon','OFFRE-1', true),
                     (CONCAT('AVIS-',nextval('idAvis_seq')), 'COMPTE-2', 'Une course agréable, surplombée d''un soleil. Une incroyable sortie', '2024-09-15', '2024-09-12', 'Solo', 'Superbe sortie', 'OFFRE-2', false),
                     (CONCAT('AVIS-',nextval('idAvis_seq')), 'COMPTE-2', 'Une très belle ville historique', '2023-05-15', '2023-05-12', 'Amis', 'À faire', 'OFFRE-3', false),
                     (CONCAT('AVIS-',nextval('idAvis_seq')), 'COMPTE-1', 'Un spectacle sympa mais sans plus', '2023-09-15', '2023-09-12', 'Famille', 'Mid tier', 'OFFRE-4', false),
                     (CONCAT('AVIS-',nextval('idAvis_seq')), 'COMPTE-2', 'J''ai passé un superbe moment. Dommage qu''il a brûlé', '2023-09-26', '2023-09-26', 'Amis', 'Excellent', 'OFFRE-4', false)
;
-- (avec estLu)
INSERT INTO _avis(identifiant_A, auteur, commentaire, dateRedaction, dateVisite, typeVisite, titre_A, identifiant_O, aUneImage_A, estLu)
             VALUES (CONCAT('AVIS-',nextval('idAvis_seq')), 'COMPTE-2', 'Pour un repas de 2 et 3 enfants, ce fut plus que moyens...Il nous a fallut attendre de recevoir la carte. Après une heure sans voir la couleur de nos plats, nous avons decider de partir. De nombreux clients ne devraient en patir sur lefficacite du service a table...','2023-03-10','2023-03-07','Famille','Lamentable', 'OFFRE-1', false, true),
                    (CONCAT('AVIS-',nextval('idAvis_seq')), 'COMPTE-3', 'First','2021-06-15','2021-06-15','Solo','FIRST', 'OFFRE-5', false, false)
;

--INSERT Table ReponseAvis (table de l'association _avis et _comptePro)
INSERT INTO _ReponseAvis(code_CP,identifiant_A,commentaire_R,dateRedaction)
              VALUES ('COMPTE-6','AVIS-8','Bonjour, nous sommes vraiment navré de voir que notre service n''était pas à la hauteur de votre attente. N''hésitez pas à repasser, nous avons améliorer notre travail d''equipe.','2024-10-24')
;

--INSERT Table est liée (table de l'association _avis et _image)
INSERT INTO _estliee(identifiant_A,  urlImg)
              VALUES ('AVIS-1', 'https://static.actu.fr/uploads/2022/03/dd9206ff0a326c1a206ff0a3285a20v-960x640.jpg'),
                     ('AVIS-4', 'https://api.cloudly.space/resize/cropratio/360/360/75/aHR0cHM6Ly9jZHQyMi5tZWRpYS50b3VyaW5zb2Z0LmV1L3VwbG9hZC9MYS1WaWxsZS1CbGFuY2hlLS00LS5qcGc=/image.webp')
;

-- INSERT Table MettrePouce (table association)
INSERT INTO _mettrePouce(estPositif, identifiant_M, identifiant_A)
              VALUES (true, 'COMPTE-1', 'AVIS-1'),
                     (false, 'COMPTE-1', 'AVIS-8'),
                     (false, 'COMPTE-2', 'AVIS-1')
;

-- INSERT Table Facturation (table association)
INSERT INTO _facturation(identifiant_Fact, identifiant_O, code_CP, montant, dateFacture, nbJourEnLigne)
              VALUES (CONCAT('FACT-2023-',nextval('idFact_seq')), 'OFFRE-1', 'COMPTE-6' , 103.54, '2023-05-01', 31),
                     (CONCAT('FACT-2023-',nextval('idFact_seq')), 'OFFRE-2', 'COMPTE-8' , 83.5, '2023-06-01', 25),
                     (CONCAT('FACT-2024-',nextval('idFact_seq')), 'OFFRE-3', 'COMPTE-9' , 48.43, '2024-12-01', 29),
                     (CONCAT('FACT-2024-',nextval('idFact_seq')), 'OFFRE-1', 'COMPTE-6' , 121.88, '2024-12-01', 29),
                     (CONCAT('FACT-2024-',nextval('idFact_seq')), 'OFFRE-2', 'COMPTE-8' , 96.86, '2024-12-01', 29),
                     (CONCAT('FACT-2024-',nextval('idFact_seq')), 'OFFRE-4', 'COMPTE-9' , 3.34, '2024-12-01', 1),
                     (CONCAT('FACT-2024-',nextval('idFact_seq')), 'OFFRE-5', 'COMPTE-10' , 76.82, '2024-12-01', 23),
                     (CONCAT('FACT-2024-',nextval('idFact_seq')), 'OFFRE-6', 'COMPTE-5' , 0, '2024-12-01', 24)                     
;

-- INSERT Table Signale (table de l'association _avis et _compte)
INSERT INTO _signale(code_C, identifiant_A)
              VALUES ('COMPTE-1','AVIS-2'),
                     ('COMPTE-4','AVIS-2'),  
                     ('COMPTE-10','AVIS-9'),
                     ('COMPTE-2','AVIS-9')                   
;

-- INSERT Table _TchatatorUtilisateur
INSERT INTO _TchatatorUtilisateur (cleAPI, typeUtilisateur, statut) VALUES
    ('xyz-98765-abc-43210-defgh', 'client', 'actif'),
    ('1a2b3c4d5e6f7g8h9i0j', 'professionnel', 'actif'),
    ('apikey-1111-2222-3333-4444', 'professionnel', 'actif'),
    ('a1b2c3d4-e5f6-7890-ghij-klmnopqrst', 'client', 'actif')
;

-- INSERT Table TchatatorMessage
INSERT INTO _TchatatorMessage (identifiant_msg, message, expediteur, destinataire, date_envoi, date_modification, estLu, estSupprime) VALUES
    (CONCAT('MSG-',nextval('idMsg_seq')), 'Bonjour, nous horaires d''ouvertures sont indiqués sur notre page d''offre', '1a2b3c4d5e6f7g8h9i0j', 'xyz-98765-abc-43210-defgh', '2024-11-03 17:10:24', CURRENT_DATE, true, false),
    (CONCAT('MSG-',nextval('idMsg_seq')), 'Vous êtes ouverts quand ?', 'xyz-98765-abc-43210-defgh', '1a2b3c4d5e6f7g8h9i0j', '2024-12-27 17:10:24', NULL, false, false),
    (CONCAT('MSG-',nextval('idMsg_seq')), 'Vous êtes un escroc', 'a1b2c3d4-e5f6-7890-ghij-klmnopqrst', 'apikey-1111-2222-3333-4444', '2024-09-10 10:29:24', '2024-09-10 10:32:00', false, true),
    (CONCAT('MSG-',nextval('idMsg_seq')), 'Avez-vous des questions ?', 'apikey-1111-2222-3333-4444', 'a1b2c3d4-e5f6-7890-ghij-klmnopqrst', '2024-09-10 10:29:24', '2025-01-01 00:00:01', false, true)
;

/* --------------- TRIGGER SUR INSERT --------------- */

-- Trigger sur vue offreRestaurant 
create or replace function offreRestaurant_insert() returns trigger as $$ -- Fonction déclenchée par un trigger sur vue et insert sur les tables correspondantes
DECLARE
  idOff VARCHAR(20) = CONCAT('OFFRE-',nextval('idOff_seq'));  -- Prends la valeur de la séquence et la concatènent avec la nomenclature
  idAdr VARCHAR(20) = CONCAT('ADR-',nextval('idAdr_seq'));    -- Prends la valeur de la séquence et la concatènent avec la nomenclature
BEGIN
  INSERT INTO _adresse (identifiant_adr, ville, codePostal, numRue, nomRue, complementAdr)
    VALUES (idAdr, UPPER(new.ville), new.codePostal, new.numRue, new.nomRue, new.complementAdr);
  INSERT INTO _offre (identifiant_O, categorie, denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, identifiant_adr, code_CP, typeOffre)
    VALUES (idOff, 'Restaurant', new.denominationPro_O, new.titre, new.resume, new.description, new.coordTel_O, new.email_O, new.siteWeb, new.note, new.nombreAvis, new.tarifsMin, new.alaUne, new.enRelief, new.enligne, new.datePubli, new.dateModif, new.nbBlackList, idAdr, new.code_CP, new.typeOffre);
  INSERT INTO _offreRestaurant (identifiant_OR, gammePrix)
    VALUES (idOff, new.gammePrix);
  
  IF new.enligne = true THEN
    UPDATE _offre SET dateEnligne = CURRENT_DATE
      WHERE _offre.identifiant_O = idOff;
  END IF;
  
--  INSERT INTO facturation(identifiant_O)
--      VALUES (idOff);
     
  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_offreRestaurant_insert
instead of insert
on offreRestaurant
for each row
execute procedure offreRestaurant_insert();


-- Trigger sur vue offreVisite 
create or replace function offreVisite_insert() returns trigger as $$ -- Fonction déclenchée par un trigger sur vue et insert sur les tables correspondantes
DECLARE
  idOff VARCHAR(20) = CONCAT('OFFRE-',nextval('idOff_seq'));  -- Prends la valeur de la séquence et la concatènent avec la nomenclature
  idAdr VARCHAR(20) = CONCAT('ADR-',nextval('idAdr_seq'));    -- ...
BEGIN
  INSERT INTO _adresse (identifiant_adr, ville, codePostal, numRue, nomRue, complementAdr)
    VALUES (idAdr, UPPER(new.ville), new.codePostal, new.numRue, new.nomRue, new.complementAdr);
  INSERT INTO _offre (identifiant_O, categorie, denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, identifiant_adr, code_CP, typeOffre)
    VALUES (idOff, 'Visite', new.denominationPro_O, new.titre, new.resume, new.description, new.coordTel_O, new.email_O, new.siteWeb, new.note, new.nombreAvis, new.tarifsMin, new.alaUne, new.enRelief, new.enligne, new.datePubli, new.dateModif, new.nbBlackList, idAdr, new.code_CP, new.typeOffre);
  INSERT INTO _offreVisite (identifiant_OV, duree_Vis, guidee)
    VALUES (idOff, new.duree_Vis, new.guidee);
    
  IF new.enligne = true THEN
    UPDATE _offre SET dateEnligne = CURRENT_DATE
      WHERE _offre.identifiant_O = idOff;
  END IF;
      
  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_offreVisite_insert
instead of insert
on offreVisite
for each row
execute procedure offreVisite_insert();


-- Trigger sur vue offreParc 
create or replace function offreParc_insert() returns trigger as $$
DECLARE
  idOff VARCHAR(20) = CONCAT('OFFRE-',nextval('idOff_seq'));
  idAdr VARCHAR(20) = CONCAT('ADR-',nextval('idAdr_seq'));
BEGIN
  INSERT INTO _adresse (identifiant_adr, ville, codePostal, numRue, nomRue, complementAdr)
    VALUES (idAdr, UPPER(new.ville), new.codePostal, new.numRue, new.nomRue, new.complementAdr);
  INSERT INTO _offre (identifiant_O, categorie, denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, identifiant_adr, code_CP, typeOffre)
    VALUES (idOff, 'Parc d''attractions', new.denominationPro_O, new.titre, new.resume, new.description, new.coordTel_O, new.email_O, new.siteWeb, new.note, new.nombreAvis, new.tarifsMin, new.alaUne, new.enRelief, new.enligne, new.datePubli, new.dateModif, new.nbBlackList, idAdr, new.code_CP, new.typeOffre);
  INSERT INTO _offreParc (identifiant_OP, nbAttraction)
    VALUES (idOff, new.nbAttraction);
    
  IF new.enligne = true THEN
    UPDATE _offre SET dateEnligne = CURRENT_DATE
      WHERE _offre.identifiant_O = idOff;
  END IF;
      
  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_offreParc_insert
instead of insert
on offreParc
for each row
execute procedure offreParc_insert();


-- Trigger sur vue offreSpectacle 
create or replace function offreSpectacle_insert() returns trigger as $$
DECLARE
  idOff VARCHAR(20) = CONCAT('OFFRE-',nextval('idOff_seq'));
  idAdr VARCHAR(20) = CONCAT('ADR-',nextval('idAdr_seq'));
BEGIN
  INSERT INTO _adresse (identifiant_adr, ville, codePostal, numRue, nomRue, complementAdr)
    VALUES (idAdr, UPPER(new.ville), new.codePostal, new.numRue, new.nomRue, new.complementAdr);
  INSERT INTO _offre (identifiant_O, categorie, denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, identifiant_adr, code_CP, typeOffre)
    VALUES (idOff, 'Spectacle', new.denominationPro_O, new.titre, new.resume, new.description, new.coordTel_O, new.email_O, new.siteWeb, new.note, new.nombreAvis, new.tarifsMin, new.alaUne, new.enRelief, new.enligne, new.datePubli, new.dateModif, new.nbBlackList, idAdr, new.code_CP, new.typeOffre);
  INSERT INTO _offreSpectacle (identifiant_OS, duree_S, capaciteAccueil)
    VALUES (idOff, new.duree_S, new.capaciteAccueil);
    
  IF new.enligne = true THEN
    UPDATE _offre SET dateEnligne = CURRENT_DATE
      WHERE _offre.identifiant_O = idOff;
  END IF;

  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_offreSpectacle_insert
instead of insert
on offreSpectacle
for each row
execute procedure offreSpectacle_insert();


-- Trigger sur vue offreActivite
create or replace function offreActivite_insert() returns trigger as $$
DECLARE
  idOff VARCHAR(20) = CONCAT('OFFRE-',nextval('idOff_seq'));
  idAdr VARCHAR(20) = CONCAT('ADR-',nextval('idAdr_seq'));
BEGIN
  INSERT INTO _adresse (identifiant_adr, ville, codePostal, numRue, nomRue, complementAdr)
    VALUES (idAdr, UPPER(new.ville), new.codePostal, new.numRue, new.nomRue, new.complementAdr);
  INSERT INTO _offre (identifiant_O, categorie, denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, identifiant_adr, code_CP, typeOffre)
    VALUES (idOff, 'Activité', new.denominationPro_O, new.titre, new.resume, new.description, new.coordTel_O, new.email_O, new.siteWeb, new.note, new.nombreAvis, new.tarifsMin, new.alaUne, new.enRelief, new.enligne, new.datePubli, new.dateModif, new.nbBlackList, idAdr, new.code_CP, new.typeOffre);
  INSERT INTO _offreActivite (identifiant_OA, duree_Act, ageRequis_Act)
    VALUES (idOff, new.duree_Act, new.ageRequis_Act);
    
  IF new.enligne = true THEN
    UPDATE _offre SET dateEnligne = CURRENT_DATE
      WHERE _offre.identifiant_O = idOff;
  END IF;
    
  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_offreActivite_insert
instead of insert
on offreActivite
for each row
execute procedure offreActivite_insert();


-- Trigger sur vue compteMembre 
create or replace function compteMembre_insert() returns trigger as $$
DECLARE
  idC VARCHAR(20) = CONCAT('COMPTE-',nextval('idC_seq'));
  idAdr VARCHAR(20) = CONCAT('ADR-',nextval('idAdr_seq'));
BEGIN
  INSERT INTO _adresse (identifiant_adr, ville, codePostal, numRue, nomRue, complementAdr)
    VALUES (idAdr, UPPER(new.ville), new.codePostal, new.numRue, new.nomRue, new.complementAdr);
  INSERT INTO _compte (code_C, motDePasse_C, nom_C, prenom_C, tel_C, email_C,  identifiant_adr, cptMembre)
    VALUES (idC, new.motDePasse_C, UPPER(new.nom_C), UPPER(LEFT(new.prenom_C, 1)) || LOWER(SUBSTRING(new.prenom_C FROM 2)), new.tel_C, new.email_C, idAdr, true);
  INSERT INTO _compteMembre (identifiant_M, pseudo)
    VALUES (idC, new.pseudo);

  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_compteMembre_insert
instead of insert
on compteMembre
for each row
execute procedure compteMembre_insert();


-- Trigger sur vue proPublic 
create or replace function proPublic_insert() returns trigger as $$
DECLARE
  idC VARCHAR(20) = CONCAT('COMPTE-',nextval('idC_seq'));
  idAdr VARCHAR(20) = CONCAT('ADR-',nextval('idAdr_seq'));
BEGIN
  INSERT INTO _adresse (identifiant_adr, ville, codePostal, numRue, nomRue, complementAdr)
    VALUES (idAdr, UPPER(new.ville), new.codePostal, new.numRue, new.nomRue, new.complementAdr);
  INSERT INTO _compte (code_C, motDePasse_C, nom_C, prenom_C, tel_C, email_C,  identifiant_adr, cptMembre)
    VALUES (idC, new.motDePasse_C, UPPER(new.nom_C), UPPER(LEFT(new.prenom_C, 1)) || LOWER(SUBSTRING(new.prenom_C FROM 2)), new.tel_C, new.email_C, idAdr, false);
  INSERT INTO _comptePro (code_CP, denomination)
    VALUES (idC, new.denomination);
  INSERT INTO _proPublic (code_CPPU) 
    VALUES (idC);

  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_proPublic_insert
instead of insert
on proPublic
for each row
execute procedure proPublic_insert();


-- Trigger sur vue proPrive 
create or replace function proPrive_insert() returns trigger as $$
DECLARE
  idC VARCHAR(20) = CONCAT('COMPTE-',nextval('idC_seq'));
  idAdr VARCHAR(20) = CONCAT('ADR-',nextval('idAdr_seq'));
BEGIN
  INSERT INTO _adresse (identifiant_adr, ville, codePostal, numRue, nomRue, complementAdr)
    VALUES (idAdr, UPPER(new.ville), new.codePostal, new.numRue, new.nomRue, new.complementAdr);
  INSERT INTO _compte (code_C, motDePasse_C, nom_C, prenom_C, tel_C, email_C,  identifiant_adr, cptMembre)
    VALUES (idC, new.motDePasse_C, UPPER(new.nom_C), UPPER(LEFT(new.prenom_C, 1)) || LOWER(SUBSTRING(new.prenom_C FROM 2)), new.tel_C, new.email_C, idAdr, false);
  INSERT INTO _comptePro (code_CP, denomination)
    VALUES (idC, new.denomination);
  INSERT INTO _proPrive (code_CPPR, SIREN, IBAN, BIC, mandatSEPA) 
    VALUES (idC, new.SIREN, new.IBAN, new.BIC, new.mandatSEPA);
  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_proPrive_insert
instead of insert
on proPrive
for each row
execute procedure proPrive_insert();


-- Trigger sur la table _decritResto (table de l'association _offreRestaurant et _tagRestaurant)
create or replace function _decritResto_insert() returns trigger as $$
BEGIN
  PERFORM _tagRestaurant.tagRestaurant FROM _tagRestaurant WHERE _tagRestaurant.tagRestaurant = new.tagRestaurant;
  IF NOT FOUND THEN
    INSERT INTO _tagRestaurant (tagRestaurant)
      VALUES (new.tagRestaurant);
  END IF;
  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_decritResto_insert
BEFORE insert
on _decritResto
for each row
execute procedure _decritResto_insert();


-- Trigger sur la table _decritParc (table de l'association _offreParc et _tagParc)
create or replace function _decritParc_insert() returns trigger as $$
BEGIN
  PERFORM _tagParc.tagParc FROM _tagParc WHERE _tagParc.tagParc = new.tagParc;
  IF NOT FOUND THEN
    INSERT INTO _tagParc (tagParc)
      VALUES (new.tagParc);
  END IF;
  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_decritParc_insert
BEFORE insert
on _decritParc
for each row
execute procedure _decritParc_insert();


-- Trigger sur la table _decritAct (table de l'association _offreActivite et _tagActivite)
create or replace function _decritAct_insert() returns trigger as $$
BEGIN
  PERFORM _tagActivite.tagActivite FROM _tagActivite WHERE _tagActivite.tagActivite = new.tagActivite;
  IF NOT FOUND THEN
    INSERT INTO _tagActivite (tagActivite)
      VALUES (new.tagActivite);
  END IF;
  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_decritAct_insert
BEFORE insert
on _decritAct
for each row
execute procedure _decritAct_insert();


-- Trigger sur la table _decritVisite (table de l'association _offreVisite et _tagVisite)
create or replace function _decritVisite_insert() returns trigger as $$
BEGIN
  PERFORM _tagVisite.tagVisite FROM _tagVisite WHERE _tagVisite.tagVisite = new.tagVisite;
  IF NOT FOUND THEN
    INSERT INTO _tagVisite (tagVisite)
      VALUES (new.tagVisite);
  END IF;
  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_decritVisite_insert
BEFORE insert
on _decritVisite
for each row
execute procedure _decritVisite_insert();


-- Trigger sur la table _decritSpectacle (table de l'association _offreSpectacle et _tagSpectacle)
create or replace function _decritSpectacle_insert() returns trigger as $$
BEGIN
  PERFORM _tagSpectacle.tagSpectacle FROM _tagSpectacle WHERE _tagSpectacle.tagSpectacle = new.tagSpectacle;
  IF NOT FOUND THEN
    INSERT INTO _tagSpectacle (tagSpectacle)
      VALUES (new.tagSpectacle);
  END IF;
  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_decritSpectacle_insert
BEFORE insert
on _decritSpectacle
for each row
execute procedure _decritSpectacle_insert();


-- Trigger sur la table _acces (table de l'association _offre et _pmr)
create or replace function _acces_insert() returns trigger as $$
BEGIN
  PERFORM _pmr.accessibilite FROM _pmr WHERE _pmr.accessibilite = new.accessibilite;
  IF NOT FOUND THEN
    INSERT INTO _pmr (accessibilite)
      VALUES (new.accessibilite);
  END IF;
  RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_acces_insert
BEFORE insert
on _acces
for each row
execute procedure _acces_insert();


-- Trigger sur la table _propose (table de l'association _langues et _offreVisite)
create or replace function _propose_insert() returns trigger as $$
BEGIN
  PERFORM _langues.langue FROM _langues WHERE _langues.langue = new.langue;
  IF NOT FOUND THEN
    INSERT INTO _langues (langue)
      VALUES (new.langue);
  END IF;
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_propose_insert
BEFORE insert
on _propose
for each row
execute procedure _propose_insert();


-- Trigger sur la vue assigner (vue de l'association _offre et _horaire)
create or replace function assigner_insert() returns trigger as $$
DECLARE
  idHor VARCHAR(20) = CONCAT('HOR-',nextval('idHor_seq'));  -- Prends la valeur de la séquence et la concatènent avec la nomenclature
BEGIN
  INSERT INTO _horaire(identifiant_HOR,jour, ouvertureMatin, ouvertureSoir, fermetureMatin, fermetureSoir)
    VALUES (idHor, new.jour, new.ouvertureMatin, new.ouvertureSoir, new.fermetureMatin, new.fermetureSoir);
  INSERT INTO _assigner(identifiant_O, identifiant_HOR)
    VALUES (new.identifiant_O, idHor);
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_assigner_insert
instead of insert
on assigner
for each row
execute procedure assigner_insert();


-- Trigger sur la table _servis (table de l'association _offreRestaurant et _typeRepas)
create or replace function _servis_insert() returns trigger as $$
BEGIN
  PERFORM _typeRepas.typeRepas FROM _typeRepas WHERE _typeRepas.typeRepas = new.typeRepas;
  IF NOT FOUND THEN
    INSERT INTO _typeRepas(typeRepas)
      VALUES (new.typeRepas);
  END IF;
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_servis_insert
BEFORE insert
on _servis
for each row
execute procedure _servis_insert();


-- Trigger sur la vue detient (table de l'association _offreParc et _attraction)
create or replace function detient_insert() returns trigger as $$
DECLARE
  idAttr VARCHAR(20) = CONCAT('ATTR-',nextval('idAttr_seq'));  -- Prends la valeur de la séquence et la concatènent avec la nomenclature
BEGIN
  INSERT INTO _attraction(identifiant_Attr, nom, ageRequis_Attr)
    VALUES (idAttr, new.nom, new.ageRequis_Attr);
  INSERT INTO _detient(identifiant_OP, identifiant_Attr)
    VALUES (new.identifiant_OP, idAttr);
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_detient_insert
instead of insert
on detient
for each row
execute procedure detient_insert();


-- Trigger sur la vue inclus (table de l'association _offreActivite et _prestation)
create or replace function inclus_insert() returns trigger as $$
DECLARE
  idPresta VARCHAR(20) = CONCAT('PRESTA-',nextval('idPresta_seq'));  -- Prends la valeur de la séquence et la concatènent avec la nomenclature
BEGIN
  INSERT INTO _prestation(identifiant_Presta, prestation, description_P)
    VALUES (idPresta, new.prestation, new.description_P);
  INSERT INTO _inclus(identifiant_Presta, identifiant_OA) 
    VALUES (idPresta, new.identifiant_OA);
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_inclus_insert
instead of insert
on inclus
for each row
execute procedure inclus_insert();


-- Trigger sur la table _estliee (table de l'association _avis et _image)
create or replace function _estliee_insert() returns trigger as $$
BEGIN
  PERFORM _image.urlImg FROM _image WHERE _image.urlImg = new.urlImg;
  IF NOT FOUND THEN
    INSERT INTO _image(urlImg)
      VALUES (new.urlImg);
  END IF;
  UPDATE _avis SET aUneImage_A = true 
    WHERE new.identifiant_A = _avis.identifiant_A;

RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_estliee_insert
BEFORE insert
on _estliee
for each row
execute procedure _estliee_insert();


-- Trigger sur la table _illustre (table de l'association _offre et _image)
create or replace function _illustre_insert() returns trigger as $$
BEGIN
  PERFORM _image.urlImg FROM _image WHERE _image.urlImg = new.urlImg;
  IF NOT FOUND THEN
    INSERT INTO _image(urlImg)
      VALUES (new.urlImg);
  END IF;
    
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_illustre_insert
BEFORE insert
on _illustre
for each row
execute procedure _illustre_insert();


-- Trigger sur la table _possede (table de l'association _offreRestaurant et _image)
create or replace function _possede_insert() returns trigger as $$
BEGIN
  PERFORM _image.urlImg FROM _image WHERE _image.urlImg = new.urlMenu;
  IF NOT FOUND THEN
    INSERT INTO _image(urlImg)
      VALUES (new.urlMenu);
  END IF;
  UPDATE _offreRestaurant SET aUnMenu = true 
    WHERE new.identifiant_OR = _offreRestaurant.identifiant_OR;
    
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_possede_insert
BEFORE insert
on _possede
for each row
execute procedure _possede_insert();


-- Trigger sur la table _represente (table de l'association _offreParc et _image)
create or replace function _represente_insert() returns trigger as $$
BEGIN
  PERFORM _image.urlImg FROM _image WHERE _image.urlImg = new.urlPlan;
  IF NOT FOUND THEN
    INSERT INTO _image(urlImg)
      VALUES (new.urlPlan);
  END IF;
  UPDATE _offreParc SET aUnPlan = true 
    WHERE new.identifiant_OP = _offreParc.identifiant_OP;
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_represente_insert
BEFORE insert
on _represente
for each row
execute procedure _represente_insert();


-- Trigger sur la table _infoOption (table association)
create or replace function _infoOption_insert() returns trigger as $$
BEGIN
  IF new.identifiant_Opt = 1 THEN
    UPDATE _offre SET alaUne = false  
      WHERE new.identifiant_O = _offre.identifiant_O;
    UPDATE _offre SET enRelief = true 
      WHERE new.identifiant_O = _offre.identifiant_O;

  ELSIF new.identifiant_Opt = 2 THEN
    UPDATE _offre SET enRelief = false 
      WHERE new.identifiant_O = _offre.identifiant_O;
    UPDATE _offre SET alaUne = true 
      WHERE new.identifiant_O = _offre.identifiant_O;

  END IF;
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_infoOption_insert
BEFORE insert
on _infoOption
for each row
execute procedure _infoOption_insert();


-- Trigger sur la vue avis
create or replace function avis_insert() returns trigger as $$
DECLARE
  idAvis VARCHAR(20) = CONCAT('AVIS-',nextval('idAvis_seq'));
BEGIN
  INSERT INTO _avis(identifiant_A, auteur, commentaire, dateRedaction, dateVisite, typeVisite, titre_A, identifiant_O, aUneImage_A)
    VALUES (idAvis, new.auteur, new.commentaire, CURRENT_DATE, new.dateVisite, new.typeVisite, new.titre_A, new.identifiant_O, new.aUneImage_A);
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_avis_insert
instead of insert
on avis
for each row
execute procedure avis_insert();


-- Trigger sur la vue reponseAvis (table association)
create or replace function reponseAvis_insert() returns trigger as $$
BEGIN
  INSERT INTO _reponseAvis(commentaire_R, dateRedaction, code_CP, identifiant_A)
    VALUES (new.commentaire_R, CURRENT_DATE, new.code_CP, new.identifiant_A);
  UPDATE _avis SET estLu = true WHERE _avis.identifiant_A = new.identifiant_A;
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_reponseAvis_insert
instead of insert
on reponseAvis
for each row
execute procedure reponseAvis_insert();


-- Trigger sur la vue mettrePouce
CREATE OR REPLACE FUNCTION mettrePouce_etat() RETURNS TRIGGER AS $$
BEGIN
  INSERT INTO _mettrePouce(estPositif, identifiant_M, identifiant_A)
    VALUES (new.estPositif, new.identifiant_M, new.identifiant_A);
  RETURN NEW;
END;
$$ LANGUAGE 'plpgsql';

CREATE TRIGGER tg_mettrePouce_etat
INSTEAD OF INSERT ON mettrePouce
FOR EACH ROW
EXECUTE PROCEDURE mettrePouce_etat();


-- Trigger sur la vue facturation (table association)
create or replace function facturation_insert() returns trigger as $$
DECLARE
  idFact VARCHAR(20) = CONCAT('FACT-',(DATE_PART('year', CURRENT_DATE + INTERVAL '1 month')) ,'-',nextval('idFact_seq'));
  offre_compte VARCHAR(20) = (SELECT _offre.code_CP FROM pact._offre WHERE new.identifiant_O = _offre.identifiant_O);
BEGIN
  
  INSERT INTO _facturation(identifiant_Fact, identifiant_O, code_CP)
    VALUES (idFact, new.identifiant_O, offre_compte);
  UPDATE _facturation 
    SET  nbJourEnLigne = pact.fn_nbJoursEnLigne(new.identifiant_O),
         montant = pact.fn_calcule_montant(new.identifiant_O)
    WHERE _facturation.identifiant_Fact = (SELECT fact.identifiant_Fact FROM _facturation fact WHERE fact.identifiant_O = new.identifiant_O AND fact.dateFacture = (DATE_TRUNC('month', CURRENT_DATE) + INTERVAL '1 month'));

RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_facturation_insert
instead of insert
on facturation
for each row
execute procedure facturation_insert();


-- Trigger sur la table _signale (table de l'association _offre et _image)
create or replace function _signale_insert() returns trigger as $$
BEGIN
    UPDATE _avis
      SET nbSignalement = nbSignalement+1;
RETURN new;
END;
$$ language 'plpgsql';

create trigger tg_signale_insert
BEFORE insert
on _signale
for each row
execute procedure _signale_insert();

/* --------------- TEST D'INSERT --------------- */

start transaction;
-- Exemple insert sur les comptes
INSERT INTO compteMembre (motDePasse_C, nom_C, prenom_C, tel_C, email_C, pseudo, ville, codePostal, numRue, nomRue, complementAdr)
  VALUES('test','test','test','0663092101','test1@test.fr','Testeur', 'test', 56000, 28,'test','test');
INSERT INTO proPublic (motDePasse_C, nom_C, prenom_C, tel_C, email_C, denomination, ville, codePostal, numRue, nomRue, complementAdr)
  VALUES('test','test','test','0656823532','test2@test.fr', 'test', 'test', 56000, 28,'test','test');
INSERT INTO proPrive (motDePasse_C, nom_C, prenom_C, tel_C, email_C, denomination, SIREN, IBAN, BIC, mandatSEPA, ville, codePostal, numRue, nomRue, complementAdr)
  VALUES('test','test','test','0612645285','test3@test.fr', 'test', 333333333,'FR7642559000011234567890121', 'CMBRFR2BXXX', FALSE, 'test', 56000, 28,'test','test');

-- Exemple insert sur les offres
INSERT INTO offreRestaurant (denominationpro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, code_CP, typeOffre, gammePrix, ville, codePostal, numRue, nomRue, complementAdr)
  VALUES('La bonne bouffe', 'La bonne bouffe', 'resume', 'description', '0213698547', 'test@gmail.com', 'https://iut-lannion.univ-rennes.fr/', 5, 999, 15.99, false, false, true, '2024-10-21', '2025-10-21', 0, 'COMPTE-5', 'Standard', '€', 'test', 56000, 28,'test','test');
INSERT INTO offreVisite (denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, code_CP, typeOffre, duree_Vis, guidee, ville, codePostal, numRue, nomRue, complementAdr)
  VALUES('La belle vue', 'La belle vue', 'resume', 'description', '0252369841', 'test14@gmail.com', 'https://iut-lannion.univ-rennes.fr/', 5, 999, 15.99, false, false, false, '2024-10-21', '2024-10-21', 0, 'COMPTE-9', 'Standard', '02:00:00', true, 'test', 56000, 28,'test','test');
INSERT INTO offreParc (denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, code_CP, typeOffre, nbAttraction, ville, codePostal, numRue, nomRue, complementAdr)
  VALUES('Festi', 'A fond le fun', 'resume', 'description', '0226359870', 'test2@test.com', 'https://iut-lannion.univ-rennes.fr/', 4.5, 999, 15.99, false, false, false, '2024-10-21', '2024-10-21', 0, 'COMPTE-9', 'Standard', 13, 'test', 56000, 28,'test','test');
INSERT INTO offreSpectacle (denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, code_CP, typeOffre, duree_S, capaciteAccueil, ville,codePostal, numRue, nomRue, complementAdr)
  VALUES('Spect', 'titre', 'resume', 'description', '0254289631', 'test@gmail.fr', 'https://iut-lannion.univ-rennes.fr/', 4, 999, 15.99, false, false, true, '2024-10-21', '2028-10-21', 0, 'COMPTE-9', 'Standard', '02:00:00', 200, 'test', 56000, 28,'test','test');
INSERT INTO offreActivite (denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, code_CP, typeOffre, duree_Act, ageRequis_Act, ville, codePostal, numRue, nomRue, complementAdr)
  VALUES('Acti', 'titre', 'resume', 'description', '0214789632', 'essai@gmail.com', 'https://iut-lannion.univ-rennes.fr/', 4, 999, 15.99, false, false, true, '2024-10-21', '2031-10-21', 0, 'COMPTE-9', 'Standard', '02:00:00', 12, 'test', 56000, 28,'test','test');
INSERT INTO offreRestaurant (denominationpro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, code_CP, typeOffre, gammePrix, ville, codePostal, numRue, nomRue, complementAdr)
  VALUES('La bouffestifie', 'La bouffe', 'resume', 'description', '0396852147', 'essai@hotmail.com', 'https://iut-lannion.univ-rennes.fr/', 5, 999, 15.99, false, true, true, '2024-10-21', '2086-10-21', 0, 'COMPTE-5', 'Standard', '€', 'test', 56000, 28,'test','test');

-- Exemple insert pour les tags
INSERT INTO _decritResto (tagRestaurant, identifiant_OR)
  VALUES ('Asiatique', 'OFFRE-12'),
         ('Test', 'OFFRE-12');
INSERT INTO _decritVisite (tagvisite, identifiant_OV)
  VALUES ('Sport', 'OFFRE-8'),
         ('Culturel', 'OFFRE-8');
INSERT INTO _decritSpectacle (tagSpectacle, identifiant_OS)
  VALUES ('Histoire', 'OFFRE-10');

-- Exemple insert pour les pmr
INSERT INTO _acces (identifiant_O, accessibilite)
  VALUES ('OFFRE-10', 'Rampe d''accès');
INSERT INTO _acces (identifiant_O, accessibilite)
  VALUES ('OFFRE-10', 'test');

-- Exemple insert pour les langues
INSERT INTO _propose (identifiant_ov, langue)
  VALUES ('OFFRE-3', 'test')
;

-- Exemple insert pour les horaires
INSERT INTO assigner (identifiant_O, jour, ouvertureMatin, ouvertureSoir, fermetureMatin, fermetureSoir)
  VALUES ('OFFRE-4', 'Samedi', '00:00', '00:00', '00:01', '00:01'),
         ('OFFRE-10', 'Lundi', '09:00:00', '18:00:00', '13:30:00', '23:30:00')
;

-- Exemple insert pour les type de repas
INSERT INTO _servis (identifiant_OR, typeRepas)
  VALUES ('OFFRE-6', 'Boissons')
;

-- Exemple insert pour les attractions
INSERT INTO detient (identifiant_OP, nom, ageRequis_Attr)
  VALUES ('OFFRE-5','test',0)
;

-- Exemple insert pour les prestations
INSERT INTO inclus (identifiant_OA, prestation, description_P)
  VALUES ('OFFRE-2','test','Un petit test pour tout check, de toute façon personne ne le lira, alors je peux écrire n''importe quoi.')
;

-- Exemple insert pour les images
INSERT INTO _estliee (identifiant_A, urlImg)
  VALUES ('AVIS-1', 'test')
;
INSERT INTO _illustre (identifiant_O, urlImg)
  VALUES ('OFFRE-1', 'test'),
         ('OFFRE-1', 'essai')
;
INSERT INTO _possede (identifiant_OR, urlMenu)
  VALUES ('OFFRE-6', 'test')
;
INSERT INTO _represente (identifiant_OP, urlPlan)
  VALUES ('OFFRE-9', 'test')
;

-- Exemple insert pour les options
INSERT INTO _infoOption (semaineLancement_Opt, duree_Opt, identifiant_Opt, identifiant_O)
  VALUES ('2025-01-01', 4, 2, 'OFFRE-5')
;

-- Exemple insert sur les avis
INSERT INTO avis (auteur, commentaire, dateVisite, typeVisite, titre_A, identifiant_O, aUneImage_A)
  VALUES ('COMPTE-11', 'Mais pourquoi vous lisez les tests, cela ne va rien t''apporter.', '2023-11-05', 'Solo', 'Un test sans importance', 'OFFRE-1', false)
;

-- Exemple insert sur les reponse d'un avis
INSERT INTO reponseAvis (commentaire_R, code_CP, identifiant_A)
  VALUES ('Merci de cette remarque on s''ameliora en consequence', 'COMPTE-6', 'AVIS-1')
;

-- Exemple insert sur le mettre un pouce
INSERT INTO mettrePouce (estPositif, identifiant_M, identifiant_A)
  VALUES (true, 'COMPTE-3', 'AVIS-1')
;


SELECT * FROM compteMembre;
SELECT * FROM _compteMembre;
SELECT * FROM _adresse;
SELECT * FROM _compte;
SELECT * FROM _offre;
SELECT * FROM offreRestaurant;
SELECT * FROM _option;
SELECT * FROM _decritResto;
SELECT * FROM _tagRestaurant;
SELECT * FROM _tagvisite;
SELECT * FROM _tagSpectacle;
SELECT * FROM _acces;
SELECT * FROM _pmr;
SELECT * FROM _propose;
SELECT * FROM _langues;
SELECT * FROM assigner;
SELECT * FROM _assigner;
SELECT * FROM _horaire;
SELECT * FROM _servis;
SELECT * FROM _typeRepas;
SELECT * FROM inclus;
SELECT * FROM _inclus;
SELECT * FROM detient;
SELECT * FROM _detient;
SELECT * FROM _estliee;
SELECT * FROM _illustre;
SELECT * FROM _possede;
SELECT * FROM _represente;
SELECT * FROM _image;
SELECT * FROM _option;
SELECT * FROM _infoOption;
SELECT * FROM _facturation;
SELECT * FROM _avis;
SELECT * FROM _reponseAvis;
SELECT * FROM _mettrePouce;
SELECT * FROM _TchatatorUtilisateur;
SELECT * FROM _TchatatorMessage;

rollback;
