PROFIL
------
id_profil (PK)
nom
prenom
role
ville
pays
email
a_propos
photo


COMPETENCE
----------
id_competence (PK)
nom_competence
id_profil (FK)


FORMATION
---------
id_formation (PK)
titre
periode
lieu
description
id_profil (FK)


PROJET
------
id_projet (PK)
titre
annee
description
lien_github
id_profil (FK)


TECHNOLOGIE
-----------
id_technologie (PK)
nom_technologie


PROJET_TECHNOLOGIE
------------------
id_projet (PK, FK)
id_technologie (PK, FK)