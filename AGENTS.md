# Instructions pour les agents

- Ce dépôt reprend TvDomSamsung, un plugin Jeedom de pilotage des Smart TV Samsung ; le projet d’origine n’est plus maintenu depuis 2023. Objectif : maintenir une copie fonctionnelle pour les versions actuelles et futures de Jeedom (> 4.6) et les composants récents, notamment PHP 8, et la préserver si le plugin disparaît du Market.
- `legacy_docs/` contient la documentation, le changelog et le tableau de compatibilité d’origine, retrouvés en ligne, avec leurs images. La plupart du contenu reste valable ; vérifier dans le code ou l’environnement actuel les indications dépendantes des versions Jeedom, PHP ou TV.
- `plugin_info/info.json` déclare encore Jeedom 3.0 : métadonnée historique, pas la cible de compatibilité de cette reprise. Le cœur (`core/class/TvDomSamsung.class.php`) dépend du framework Jeedom chargé depuis `core/php/core.inc.php`, extérieur à ce dépôt.
- Routage TV : `TvParametres::getClassName()` choisit le connecteur, puis `TvConnector` l’instancie. Legacy utilise TCP ; Tizen, WebSocket ; le modèle J a son connecteur dédié.
- Les dépendances PHP sont vendored dans `3rdparty/vendor` ; aucun `composer.json` racine. Éviter les mises à jour Composer globales sans vérifier la compatibilité.
- React Promise v2.5.1 peut résoudre avec `null` après une négociation TLS ; sous PHP 8, `method_exists(null, ...)` déclenche une `TypeError`. Toute adaptation doit protéger l’appel avec `is_object($promiseOrValue)` dans `3rdparty/vendor/ratchetphp/react/promise/src/functions.php`.
- Le démon Python est dans `resources/smartJHDaemon`. `resources/install_apt.sh` installe avec `sudo pip`, supprime/recompile les `.pyc` et attribue le répertoire à `www-data` ; ne pas lancer ce script pour une validation courante.
- Aucun test, build ou lint de projet n’est configuré à la racine. Vérification PHP ciblée : `php -l chemin/du/fichier.php`. Les tests fonctionnels nécessitent Jeedom et, selon le connecteur, une TV ou le démon.
