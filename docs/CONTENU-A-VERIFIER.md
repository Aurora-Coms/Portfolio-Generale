# Contenu à vérifier

Les données de départ (fin de `database.sql`) ont été rédigées à partir des
informations fournies par Alexandre. Tout ce qui figure ci-dessous a été
**supposé, reformulé ou rédigé sans information précise** : à relire et à
corriger depuis l'administration (`/admin`) avant de diffuser le site.

Légende : **[supposé]** = information inventée de façon plausible ;
**[à compléter]** = champ volontairement laissé en trame ; **[vide]** = à
renseigner obligatoirement.

---

## 1. Réglages (Administration > Réglages)

| Clé | Valeur mise | À vérifier |
|---|---|---|
| `linkedin_url` | renseigné | https://www.linkedin.com/in/alexandre-derbez-9b32b4253/ (fourni par Alexandre) |
| `github_url` | renseigné | https://github.com/ADERBEZ (fourni par Alexandre) |
| `contact_email` | derbez.alexandre84@gmail.com | **[fourni]** Affichée sur la page Contact et dans le pied de page ; reçoit aussi les messages du formulaire (version PHP). Autre adresse donnée : derbez.alexandre84@outlook.com (non affichée) |
| `hero_tagline` | « En 1re année au Campus St Jean-Baptiste de La Salle à Avignon… » | Accroche rédigée par Claude : la relire |
| `meta_description` | « Portfolio d'Alexandre Derbez, étudiant en BTS CIEL option IR à Avignon : labs réseau et cybersécurité, stages en maintenance informatique et jeux Roblox scriptés en Lua. » | Texte affiché par Google sous le titre du site, sans date pour ne pas se périmer |
| `about_text` | 4 paragraphes à la 1re personne (réécrits le 29/11/2026) | Voir détail ci-dessous |
| `legal_host` | Hostinger International Ltd., 61 Lordou Vironos Street, 6023 Larnaca, Chypre | Vérifier l'adresse sur les mentions légales actuelles de Hostinger |
| `cv_updated_at` | vide | Rempli automatiquement à l'envoi du CV en PDF |

### Texte « À propos » (`about_text`)
- **[rédigé]** Proposé par Claude le 29/11/2026 à la demande d'Alexandre, d'après le CV de novembre 2026 : formation, 6 stages (dépannage, déploiement, câblage, aide aux utilisateurs), jeux Roblox (Cardverse, Site Protégé-01), stage recherché. Sans date, pour ne pas se périmer (les dates sont dans le bandeau et le bloc « En bref »). À relire et à reformuler avec ses mots si besoin.

### Image de partage (`public_html/assets/img/og-default.png`)
- **[rédigé]** Refaite le 29/11/2026 en Lagon, avec la photo du CV, sans date de stage (l'ancienne annonçait encore 2026).

---

## 2. Catégories et tags (Administration > Catégories, Tags)

- **[supposé]** Les descriptions des 8 catégories (ex. « Mécaniques complètes : progression, sauvegarde, classements, interfaces. »).
- La catégorie de jeux « Autres » et les catégories techniques « Réseau », « Cybersécurité », « TP & CTF » n'ont encore aucun projet publié : les remplir ou les supprimer.
- **[supposé]** Tags créés sans être liés à un projet : Physique, Raycast, Réseau, Linux, Windows, Cisco, Packet Tracer, Wireshark, Git. Les supprimer s'ils ne servent pas.
- Tags C et Assembleur **non créés** : le langage de « Création d'un réel OS » n'est pas connu. Les ajouter (avec Rust ou autre) une fois le projet décrit.
- **[supposé]** Liaisons projets ↔ tags :
  - TARDIS : Lua, Luau, Roblox Studio, RemoteEvents, ModuleScripts, TweenService, Interface (UI)
  - Portail du TVA : Lua, Luau, Roblox Studio, RemoteEvents, TweenService
  - Cardverse : Lua, Luau, Roblox Studio, DataStore, RemoteEvents, ModuleScripts, Interface (UI)
  - OS Fondationnaire : Lua, Roblox Studio, OS
  - Création d'un réel OS : OS

---

## 3. Projets de jeux (Administration > Projets)

Pour tous les projets : **statut « en cours »** [supposé], **date vide**
(inconnue), **aucune vidéo YouTube, aucun lien externe, aucune image**.
Ajouter des captures d'écran depuis la page Images de chaque projet.

Seuls les faits suivants viennent d'Alexandre : le nom des projets, leur
thème (Doctor Who, Loki / TVA, jeu de cartes avec factions, XP, saisons et
classements), le fait qu'ils sont entièrement scriptés en Lua, objets
compris. **Toute la description technique (« comment ») a été rédigée par
Claude** à partir des mécanismes Roblox habituellement nécessaires. Il faut
la confronter à ton code réel et supprimer ce qui ne correspond pas.

### TARDIS (publié, mis en avant)
- **[supposé]** Intérieur = salle séparée hors de la carte, avec téléportation par `CFrame` à l'entrée et à la sortie.
- **[supposé]** Commandes de la console via `ProximityPrompt` ou `ClickDetector`.
- **[supposé]** `RemoteEvent` avec vérifications serveur (joueur dans la salle, machine pas déjà en vol).
- **[supposé]** Machine à états dans un `ModuleScript` (au sol, dématérialisation, vol, rematérialisation).
- **[supposé]** Animation de la dématérialisation par `TweenService` sur la transparence, sons et lumières, effets joués par des `LocalScript`.
- **[supposé]** Interface `ScreenGui` affichant l'état et la destination.
- **[supposé]** Choix d'une destination sur la console.
- **[supposé]** Utilisation par plusieurs joueurs en même temps.
- **[supposé]** Toute la partie « Ce que j'ai appris », dont « Si je devais recommencer, je commenterais davantage mon code… ».

### Portail du TVA (publié, plus mis en avant depuis le 29/11/2026)
- **[supposé]** Ouverture en trois étapes (point lumineux, agrandissement, stabilisation) avec `TweenService`, `ParticleEmitter`, `PointLight` et sons.
- **[supposé]** Ouverture déclenchée depuis « un objet ou une commande prévus pour cela » : préciser lequel.
- **[supposé]** Vérifications serveur : droit d'ouvrir, proximité, délai minimum entre deux ouvertures, un seul portail ouvert à la fois.
- **[supposé]** Zone de détection dans l'ouverture, téléportation par `CFrame` du `HumanoidRootPart` avec décalage entre joueurs, fondu à l'écran côté client.
- **[supposé]** Fermeture automatique après un temps défini.
- **[supposé]** Destination : le texte parle d'un « point d'arrivée » sans préciser où mène le portail. À compléter.
- **[supposé]** Partie « Ce que j'ai appris » (synchronisation, cas limites, performances sur téléphone).

### Cardverse (publié, mis en avant, terminé)
- **[fourni]** D'après le CV de novembre 2026 : « jeu mobile de cartes à collectionner : anomalies issues de différentes factions et éléments, progression (XP, missions, saisons, classement), boutique ». Résumé, contexte et objectifs complétés avec ces éléments le 29/11/2026.
- **[supposé]** Étude de cas : rôle « Projet personnel », résultat « Jeu terminé : collection, missions, saisons et boutique ». Durée non renseignée.
- **[supposé]** Cartes et factions décrites dans des `ModuleScript` sous forme de tables (nom, faction, rareté, caractéristiques). La notion de **rareté** n'a pas été donnée par Alexandre.
- **[supposé]** Calcul de l'XP uniquement par le serveur.
- **[supposé]** Sauvegarde avec `DataStoreService` (à l'arrivée, au départ, à intervalles réguliers), appels protégés par `pcall` avec nouvelles tentatives.
- **[supposé]** Classements avec `OrderedDataStore`, une clé par saison, historique conservé.
- **[supposé]** `RemoteEvent` et `RemoteFunction` pour consulter la collection, jouer une carte, réclamer une récompense.
- **[supposé]** Interface `ScreenGui` + `TweenService`, mise en page `UIGridLayout`, `UIListLayout`, `UIAspectRatioConstraint`, adaptée au téléphone.
- **[supposé]** Mode de jeu : le texte ne dit pas comment se déroule une partie (combat de cartes, ouverture de paquets, échanges…). À préciser, ainsi que le nom des factions.
- **[supposé]** Partie « Ce que j'ai appris », dont « Cardverse est aussi le projet sur lequel j'ai le plus appris à corriger et améliorer un code existant ».

### Site Protégé-01 (publié, en cours, ajouté le 29/11/2026)
Rédigé d'après les notes d'Alexandre (tableaux de tâches et messages de l'équipe, Google Drive et Gmail).
- **[fourni]** Jeu de roleplay inspiré de l'univers SCP, développé en équipe depuis février 2026. Constructions : confinement léger, moyen et élevé, gate-alpha, bunker alpha, zone administrative, spawn. Équipes et spawn terminés ; interface staff (Adonis) et système de portes à cartes d'accès en cours.
- **[fourni]** Sur d'autres serveurs de roleplay : environ 200 couleurs associées aux TeamTags, matrice de permissions des portes pour 55 rôles, pôle développement de la direction d'un serveur, salle serveur et voyants d'alerte (script écrit en partie avec un ami).
- **[à confirmer]** Nom de l'équipe « Studio Opex » et intitulé du rôle « Développeur (builds et scripts) ».
- **[volontairement absent]** Pseudo Roblox, noms des autres membres et liens vers les serveurs : à ajouter seulement si Alexandre le souhaite.
- **[rédigé]** Schéma (joueur, équipe, carte d'accès, porte ; carte du site ; interface staff) dessiné pour le site : ce n'est pas une capture du jeu.

### OS Fondationnaire (BROUILLON, mis en avant)
- **[à compléter]** Résumé : « Description à compléter depuis l'administration. »
- **[à compléter]** Contexte, travail réalisé et apprentissages : trames de questions commençant par « À compléter : ». Remplacer chaque question par la réponse, puis publier.
- **[supposé]** Rangé dans Roblox + Systèmes de jeu.

### Projet « Turret »
- Retiré à la demande d'Alexandre : il n'existe pas dans les données de départ.

---

## 4. Projets techniques

### Réalisation d'un système d'exploitation aidé de l'IA (PUBLIÉ, statut « Projet futur », plus mis en avant ni illustré depuis le 29/11/2026)
- **[fourni]** Titre et nature du projet donnés par Alexandre : projet futur, réalisé avec l'aide de l'IA.
- **[rédigé]** Résumé et contexte rédigés à partir de cette phrase (motivation, rôle de l'IA comme assistant) : à relire. Les sections « Ce que j'ai fait » et « Ce que j'ai appris » sont vides (masquées) tant que le projet n'a pas commencé.
- **[supposé]** Rangé dans la catégorie Systèmes, tag « OS ».

### Labs : 6 travaux pratiques (projets techniques, catégorie « TP & CTF »)
Rédigés le 29/11/2026 d'après les fiches de TP remplies par Alexandre (Google Drive), sans reprendre les questions ni les noms de personnes. Seules les étapes réellement répondues sont décrites.
- **[fourni]** Interface, ports et services (TP Réseau n°1, étapes 0 et 4) ; Capture de trames tcpdump et Wireshark (étape 5) ; Scapy (étape 6) ; Git et GitHub (TP Programmation n°2) ; ESP32 sur Wokwi (co-enseignement, séance 2) ; Compilation C++ (TP n°1).
- **[à confirmer]** Publication des TP : demander l'accord des professeurs. Pour retirer un lab : Administration > Projets > décocher « Publié ».
- **[à confirmer]** Le TP de compilation C++ est daté d'octobre 2025, un an avant les autres TP (2026).
- **[retiré volontairement]** Noms de camarades et d'enseignants, comptes de session, noms d'hôtes, organisation GitHub de la classe, et les identifiants trouvés dans `challenge.pcap` (de type « flag », à ne pas publier).
- **[non publié]** Étapes 7 (DHCP) et 8 (IPv6) du TP Réseau, notebook sur les masques (exercices IP non faits), TD objets connectés : pas assez de réponses.
- **[rédigé]** Schémas des 6 labs dessinés pour le site d'après les réponses (adresses IP privées de la salle conservées, adresse MAC de la passerelle retirée).
- **[rédigé]** Champs d'étude de cas des labs : rôle « TP de BTS CIEL », résultat en une phrase. Côté jeux, seuls Cardverse et Site Protégé-01 en ont : à compléter pour TARDIS et le Portail du TVA (rôle, durée, nombre de joueurs ou de visites).

### Images des projets
- **[fourni]** TARDIS : 3 captures (intérieur en couverture, extérieur, portes ouvertes). Portail du TVA : 1 capture. Textes alternatifs rédigés d'après les images : à relire.
- **[rédigé]** Cardverse : **illustration** dessinée pour le site (ce n'est pas une capture du jeu ; les valeurs affichées sont décoratives). À remplacer par de vraies captures (Administration > Projets > Images).
- **[retiré]** Illustration de l'OS retirée le 29/11/2026 : le projet n'a pas commencé.
- **[choisi]** Projets mis en avant sur l'accueil (29/11/2026) : TARDIS, Capture de trames tcpdump et Wireshark, Cardverse, Site Protégé-01.

---

### Site officiel et mention « En développement »
- **[choisi]** Depuis le 29/11/2026, la version 3 est le site officiel (racine de GitHub Pages), à la demande d'Alexandre. La version 2 reste sous `/v2/`, la version 3 aussi sous `/v3/`.
- **[choisi]** Mention « En développement » affichée (réglage `dev_notice`, Administration > Réglages > État du site) : étiquette sous le nom dans l'en-tête et phrase dans le pied de page. À décocher quand le site est terminé.

### Couleur du site (versions 2 et 3)
- **[choisi]** Palette **Lagon** (#0F766E), choisie par Alexandre le 29/11/2026, parmi indigo, 5 verts (Émeraude, Forêt, Sauge, Lagon, Tilleul) et 5 rouges (Bordeaux, Carmin, Brique, Framboise, Écarlate). Réglage `accent` : Administration > Réglages > Couleur du site.
- **[rédigé]** Schémas des labs, de Site Protégé-01 et illustrations de Cardverse et de l'OS redessinés aux couleurs de Lagon. La version 1 (thème sombre « éditeur de code ») garde son accent violet.

### Version 3 : bloc « En 30 secondes » de l'accueil
- **[fourni]** Mobilité « Avignon et alentours, en train » (réglage `mobility`, Administration > À propos), d'après la maquette validée le 29/11/2026.
- **[fourni]** Photo tirée du CV de novembre 2026 : `public_html/assets/img/profile.webp` (480 px, bloc « En bref » de l'accueil, page À propos, image de partage).
- **[à fournir]** CV en PDF : celui de novembre 2026 affiche encore « XX/20XX à XX/20XX » dans les 3 cadres de stage. Il sera publié dès réception d'une version avec les dates.
- **[fourni]** Recherche de stage du **17 mai au 25 juin 2027** (CV de novembre 2026, réglages `internship_start` et `internship_end`). Le bandeau, le bloc « En 30 secondes » et les appels à l'action s'affichent jusqu'au 25 juin 2027 puis se masquent tout seuls.

## 5. Parcours (Administration > Parcours)

Réécrit le 29/11/2026 : **9 étapes** détaillées. Sources : dossier de synthèse des 6 PFMP (2025), rapports et journaux de bord de stage, conventions de stage, CV de 2023, 2024 et novembre 2026 (Google Drive et Gmail d'Alexandre). Aucun nom de tuteur, de professeur ni de camarade n'est publié.

| Étape | Dates affichées | À vérifier |
|---|---|---|
| BTS CIEL option IR, La Salle | depuis septembre 2025 | **[rédigé]** Programme résumé d'après les TP ; lien vers les labs |
| Stage de BTS, service informatique de La Salle | 18/05 → 26/06/2026 | **[à confirmer]** Dates et missions tirées de la **convention** (dépannage, projet de portail captif) : vérifier que le stage a bien eu lieu ainsi, et ajouter ce qui a été réellement fait. Le chiffre « 6 stages » de l'accueil compte les PFMP du Bac Pro : le passer à 7 dans `app/Views/themes/v3/site/home.php` une fois ce stage confirmé |
| Cité scolaire Frédéric Mistral, intendance | 24/02 → 14/03/2025 | **[déduit]** Rufus, Windows 10, Filius, VS Code, AppSheet : attribués à ce stage d'après le dossier de synthèse, à confirmer |
| La Salle, service informatique (2 périodes) | 29/01/2024 → 20/11/2024 | **[à confirmer]** Les dates de la période de novembre 2024 ne sont pas les mêmes selon les documents ; la fin retenue est le 20/11/2024 |
| Cité scolaire Frédéric Mistral, équipe informatique | 13/05 → 31/05/2024 | **[déduit]** Filius, VS Code, salon des métiers du 15 mai : attribués d'après le dossier de synthèse |
| La Salle, service technique et sécurité (avec S.M.I.R. la 1re semaine) | 05/06 → 23/06/2023 | **[fourni]** Rapport de stage de juin 2023 |
| CNRS, LNC (UMR 7291), service DI2S2C | 27/02 → 17/03/2023 | **[fourni]** Tickets, écran, imprimante ; **[à confirmer]** devis de 1 500 € et programme MATLAB pour l'EEG (vus en observation) |
| Bac Pro SN option RISC | 2022 → 2025, diplôme obtenu | **[fourni]** 6 PFMP : 1 au CNRS, 3 à La Salle, 2 à Mistral |
| Stage d'observation de 3e, ARTELIA Industrie, Martigues | 14/12 → 18/12/2020 | **[fourni]** AutoCAD, schéma électrique, fiche de sécurité |

---

## 6. Compétences (Administration > Compétences)

Organisation : **thèmes > sous-catégories > compétences** (Administration >
Thèmes de compétences, Sous-catégories de compétences, Compétences).

- [x] **Niveaux CONFIRMÉS par Alexandre** (novembre 2026) : plus rien à
  vérifier de ce côté. Échelle : 1 Notions · 2 Bases · 3 Intermédiaire ·
  4 Avancé · 5 Maîtrise. Langues : libellé CECRL (A1, A2…) ou « Langue
  maternelle » à la place du libellé standard.
- [x] Savoir-être et autres atouts : sans niveau (pas de barre), comme demandé.
  « Persévérance », permis B et secourisme non retenus.
- [ ] **Seules les descriptions restent à relire** (une phrase par compétence,
  rédigée par Claude sauf mention contraire). Les corriger ou les vider
  depuis l'administration si elles ne correspondent pas à ce que tu fais
  réellement.

| Thème · sous-catégorie | Compétences dont la description est à relire | Remarque |
|---|---|---|
| Informatique & réseaux · Réseau | les 5 | descriptions d'origine conservées |
| Informatique & réseaux · Systèmes | les 5 | « Windows Server » renommée « Windows Server / Active Directory » |
| Informatique & réseaux · Cybersécurité | Menaces et attaques courantes, Sécurisation d'un poste | réécrites en « Premières notions : … » pour coller au niveau 1 |
| Informatique & réseaux · Cybersécurité | Hygiène informatique, Validation côté serveur | descriptions d'origine conservées |
| Informatique & réseaux · Outils | GitHub | **nouvelle** description, générique |
| Informatique & réseaux · Outils | Cisco Packet Tracer, Wireshark, Outils de diagnostic matériel, Git | descriptions d'origine conservées |
| Développement · Scripting / Lua | les 3 | descriptions d'origine conservées |
| Développement · Scripting / Web | HTML, CSS, JavaScript, PHP, SQL et bases de données (MySQL) | **nouvelles** descriptions, génériques (aucun projet cité) |
| Développement · Autres langages | C / C++, Bash / ligne de commande, Java | **nouvelles** descriptions, génériques |
| Développement · Autres langages | Python | description d'origine conservée (déplacée depuis Scripting / Lua) |
| Électronique | Mesures, Microcontrôleurs, Soudure | **nouvelles** descriptions, génériques |
| Savoir-être | Travail en équipe, Relation avec les utilisateurs, Rigueur et organisation, Curiosité et autoformation | tes exemples, reformulés à la 1re personne sans en changer le sens ; « Autonomie » sans exemple (à compléter si tu veux) |
| Autres atouts | Formation BIA | « Formation suivie, sans passage du diplôme. » (ton texte) |
| Langues | Français, Anglais, Espagnol | pas de description |

---

## 7. Centres d'intérêt (Administration > Centres d'intérêt)

- **[fourni]** Repris du CV de novembre 2026 : VTT, création de jeux vidéo, communautés en ligne (serveurs Discord). Affichés en simple liste sur la page À propos (versions 2 et 3).
- **[à confirmer]** Langues : le site cite Français, Anglais et Espagnol ; le CV ne cite que Français et Anglais.

---

## 8. Ce qui n'est PAS dans les données de départ

- Aucun compte administrateur : utiliser `public_html/setup-admin.php` (puis le supprimer).
- Aucune image de projet, aucun CV en PDF, aucun message.
- Aucun chiffre (joueurs, visites, nombre de cartes) n'a été inventé.
