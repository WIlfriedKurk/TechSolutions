# TechSolutions : à quoi sert chaque page

## Pages publiques (tout le monde peut les voir)

| Page | Utilité |
|---|---|
| `index.php` | Page d'accueil : présentation de l'entreprise et tableau des formules. |
| `services.php` | Les formules avec leurs prix HT et TTC (calcul de la TVA). |
| `entreprise.php` | L'histoire de l'entreprise et la liste de l'équipe (lue dans la base). |
| `contact.php` | Coordonnées, horaires et formulaire de contact (enregistré dans la table `messages`). |
| `actualite.php` | Un article d'actualité sur la cybersécurité. |

## Espace salariés

| Page | Utilité |
|---|---|
| `connexion.php` | Formulaire de connexion des salariés. |
| `verifier.php` | Vérifie l'identifiant et le mot de passe, puis ouvre la session (ou affiche une erreur). |
| `espace.php` | Page d'accueil du salarié connecté (ses infos et ses liens). |
| `messages.php` | Lire et supprimer les messages reçus. |
| `deconnexion.php` | Ferme la session et renvoie à l'accueil (sert aussi aux clients). |

## Réservé à l'administrateur

| Page | Utilité |
|---|---|
| `utilisateurs.php` | Liste des comptes salariés. |
| `ajouter.php` | Formulaire pour créer un compte salarié. |
| `creer.php` | Enregistre le nouveau compte dans la base (ou erreur si l'identifiant existe déjà). |
| `supprimer.php` | Supprime un compte salarié (si "Je confirme" est coché). |
| `clients.php` | Liste des comptes clients. |
| `admin-modifier-client.php` | Modifier le compte d'un client (avec "Je confirme"). |
| `supprimer-client.php` | Supprime un compte client (si "Je confirme" est coché). |

## Espace clients

| Page | Utilité |
|---|---|
| `client.php` | Formulaire de connexion des clients. |
| `verifier-client.php` | Vérifie l'identifiant et le mot de passe du client. |
| `inscription-client.php` | Créer un compte client. |
| `espace-client.php` | Page d'accueil du client connecté (ses infos et ses liens). |
| `modifier-client.php` | Le client modifie ses informations et son mot de passe. |
| `contact-client.php` | Le client envoie un message (il arrive dans `messages.php`). |

## Fichiers communs

| Fichier | Utilité |
|---|---|
| `inc/infos.php` | Les infos de l'entreprise (nom, ville, téléphone, adresse, année de création). |
| `inc/bdd.php` | La connexion à la base de données. |
| `inc/pied.php` | Le pied de page affiché en bas de chaque page. |
| `css/style.css` | Le style de tout le site. |
| `sql/techsolutions.sql` | Création de la base (salariés, messages). |
| `sql/clients.sql` | Création de la table des clients. |

## À retenir

- Un salarié et un client ne peuvent pas être connectés en même temps.
- Les mots de passe sont enregistrés chiffrés (`password_hash`) et vérifiés avec `password_verify`.
- Les suppressions demandent toujours de cocher "Je confirme".
