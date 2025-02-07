#verifer les version de php et composer
 php --version
PHP 8.1.2-1ubuntu2.20 (cli) (built: Dec  3 2024 20:14:35) (NTS)
 composer --version
Composer 2.2.6 
ssh-keygen -t rsa -b 4096 -C "jhennebo@gmail.com"
DAns gitlab :   Accède aux paramètres de SSH Keys :

    Clique sur ta photo de profil en haut à droite de GitLab.
    Dans le menu, clique sur "Preferences".
    Dans le menu à gauche, clique sur "SSH Keys".

Ajoute ta clé publique :

    Dans le champ "Key", colle la clé publique que tu viens de copier depuis ton serveur.
    Donne-lui un titre (par exemple "Serveur VPS s") et clique sur "Add key".
verifie la connection
ssh -T git@gitlab.com
Tu peux maintenant ajouter GitLab comme un autre dépôt distant, par exemple sous le nom gitlab.

Pour ajouter le dépôt GitLab, utilise cette commande :

git remote add gitlab https://gitlab.com/my-gitlab-group760151/symfony-vps-s.git

2. Vérifier les dépôts distants

Tu peux maintenant vérifier que tu as bien les deux dépôts configurés :

git remote -v

Tu devrais voir quelque chose comme ça :

origin  https://github.com/julienh62/eolia-5.4.git (fetch)
origin  https://github.com/julienh62/eolia-5.4.git (push)
gitlab  https://gitlab.com/my-gitlab-group760151/symfony-vps-s.git (fetch)
gitlab  https://gitlab.com/my-gitlab-group760151/symfony-vps-s.git (push)

3. Pousser vers GitHub et GitLab

Maintenant, tu peux pousser tes changements vers GitHub et GitLab indépendamment.
Pour pousser vers GitHub :

git push origin main

Pour pousser vers GitLab :

git push gitlab main

creer un runner
