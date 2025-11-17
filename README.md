# PHP - Discover PDO

Ce dépôt a pour but de faire découvrir PDO et son utilisation au sein de PHP. 

## Exercice 1
Executez en ligne de commande le script php `test_mysql_connection.php`. 
> php test_mysql_connection.php

En toute logique, le script devrait échouer.
Il s'agit d'un script utilisant pdo pour se connecter à une base de données. 
Les identifiants sont forcément faux, et privilégiez toujours pdo à mysqli. 

Remplacez ce script par un code de votre composition.Les identiants doivent être stockés séparément dans un fichier `.env` ou un fichier `config.php`.

Le fichier .env.sample a été mis à votre disposition pour celà.
`cp .env.sample .env`

Essayez de faire passer l'ensemble des tests fournis.

## Exercice 2
Dans le cadre d'un contexte relativement simple, implémenter 5 pages php connectées à une base de données. 

Ce projet peut être réalisé en binôme.

### Contexte

Le festival de votre commune a des soucis dernièrement avec son logiciel pour la gestion des concerts et a fait appel à vous. Ils aimeraient que vous fassiez un prototype pour un outil le remplaçant.

Une analyse a été réalisée par votre chef de projet et il a morcelé le tout en plusieurs sprints.

Dans un premier temps, l'application devra juste pouvoir permettre la saisie des groupes. Tout simplement car il s'agit de la première fonctionnalité qui sera testée Mercredi prochain !

Et il vous demande d'en réaliser un formulaire de saisie.

Chaque groupe devra s'inscrire et saisir l'ensemble des musiciens qui le composent.
Un groupe se distinguera par un nom, une catégorie de musique, un pays d'origine, un email de contact, une ou plusieurs photos, une description et d'un tarif de prestation en euros.

Un fichier sql a été fourni

### Production attendue

 - Réaliser un site avec cinq pages permettant :
	 - `create.php` : Enregistrer un nouveau groupe
	 - `index.php` : Visualiser l'ensemble des groupes existants au sein de la base de données
	 - `show.php?id={id}` : Visualiser un groupe
	 - `edit.php?id={id}` :Modifier un groupe
	 - `delete.php?id={id}` : Supprimer un groupe
 - Un minimum d'attention à la mise en page est attendu

Attention, les fichiers show, edit et delete ont un paramètre d'url spécifié. 
En PHP, il est récupérable au sein d'un tableau $_GET.

### Bonus
Le chef de projet regarde votre travail et déplore le fait de ne pas avoir respecté le concept du **D**on't **R**epeat **Y**ourself, et voit la répétition de vos connections à la base de données.
Il vous demande d'utiliser le design pattern du Singleton.

```php
<?php
class DatabaseSingleton{
        private static $instance = null;
        private $conn;
        
        private function __construct()
        {
          $host= '127.0.0.1';
          $port=3306;
          $dbname = 'test';
          $user = 'root';
          $password = '123Soleil';
          try {
           $this->conn = new PDO(
               "mysql:host=$host:$port;dbname=$dbname",
               $user,
               $password,      
                array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));      
          } catch (PDOException $e) {
            error_log('Error whilst connecting to database. ');
            throw $e;
          }
        }
        
        public static function getInstance()
        {
          if(!self::$instance)
          {
            self::$instance = new DatabaseSingleton();
          }
         
          return self::$instance;
        }
        
        // TODO : Implement the functionnality with a prepared statement instead of a direct query
        public function query(string $query): array
        {
          $results = $this->conn->query($query);
          return $results->fetchAll( PDO::FETCH_COLUMN);
        }
      
}
```

Il apprécierai également que vous affichiez des messages d'informations lors de la saisie d'utilisateurs : 
 - Lorsque les champs ne respectent pas le format souhaité
 - Lorsqu'une saisie est tombée en erreur
 - Lorsqu'une saisie a été un succès.
 - Lorsque la base de données n'est pas accessible (vous pouvez simuler celà en arrêtant le service mysql)

 # Barème (20 pts)
  - 2 Respect des consignes
  - 10 Présence des 5 pages demandées, fonctionnelles
  - 2 Respect des bonnes pratiques et propreté du code
  - 3 Esthétique du livrable (Responsive)
  - 1 Présence d'un fichier SQL pour la structure et data de la BDD
  - 2 Livraison par le biais d'un dépôt git
    - Présence d'un fichier README expliquant à minima comment installer et faire fonctionner ce dépot
