<?php
/*   
* Training: Connect to a mysql or mariadb database
*
* 
*/

function db_connect() {
    $hostname = 'localhost';
    $port = 3306;
    $dbname = 'festival';
    $dbuser = 'root';
    $dbpass = 'password';
    // TODO : Checkout what a try / catch method does
    // try {
        $dbh = new PDO("mysql:host=$hostname:$port;dbname=$dbname", $dbuser, $dbpass);
    // } 
    // catch(PDOException $exception) {
    // TODO : Check out what a var_dump does
    //     var_dump($exception->getMessage( ));
    //     var_dump($exception->getCode( ));
    // }
    return $dbh;
}


function exercice1_connectToDatabase(PDO $database_handler) {
    // Check that the database is properly set and try reading records

    // TODO: STEP 1 : Fix the credentials set above so that the connection works on your computer on your local database.

    $sql = "SELECT * FROM Groupes;";
    $data = [];

    $sth = $database_handler->prepare($sql);
    $is_successful = $sth->execute($data);

    assert ($is_successful, "Error while connecting to the database");

    // FIXME: STEP 2 : Please define the configuration variables in an external file `config.php`  untracked by git
    // FIXME: STEP 3 : Even better than using a `config.php` file, use a `.env` file.
}

function exercice2_insertInDatabase(PDO $database_handler, Array $group) {
    // Create a record in the database.

    // TODO: Your code comes here ! 

    
    // Checking that you did the expected work
    $nom = $group["nom"];
    $result = $database_handler->query("SELECT count(*) FROM Groupes WHERE nom = '$nom'")->fetchColumn();
    if ($result == 0){
        throw new AssertionError("You have not created the group record $nom in the database...");
    }
}
    
function exercice3_updateInDatabase(PDO $dbh, string $nom, Array $champs){
    // Update a record in the database. The record is specified by it's name value, a list of fields is given in the array

    // TODO: Your code comes here ! 

    // Checking that you did the expected work
    $result = $dbh->query("SELECT email, photo FROM Groupes WHERE nom = '$nom'")->fetch();
    if ($result['email'] != $champs["email"]){
        throw new AssertionError("You have not updated the email field for group $nom in the database...");
    }
    if ($result['photo'] != $champs["url"]){
        throw new AssertionError("You have not updated the email field for group $nom in the database...");
    }
}

function exercice4_deleteInDatabase(PDO $dbh, string $nom){
    // Delete a specific record specified by it's name.

 // TODO: Your code comes here ! 

     // Checking that you did the expected work
    $result = $dbh->query("SELECT count(*) FROM Groupes WHERE nom = '$nom'")->fetchColumn();
    if ($result != 0){
        throw new AssertionError("You have not deleted the group record $nom in the database...");
    }
}



/*
Here is the code executed...
*/

$group = [
    "nom" => "Naheulband", 
    "description" => "Groupe de musique humoristique français, dérivé de la fiction audio Le Donjon de Naheulbeuk",
    "cout" => 666,
    "pays_origine" => "France",
    "musiciens" => "Knarf, Lady Fae of Chaos, Tony Beaufils, Lili la Guerrière et Dimitri Halby",
    "url" => "https://upload.wikimedia.org/wikipedia/commons/thumb/5/53/Naheulband_%C3%A0_Polymanga_-_01.jpg/500px-Naheulband_%C3%A0_Polymanga_-_01.jpg"
];
$updated_fields = [
    "email" => "naheulband@pen_of_chaos.fr", 
    "url" => "https://upload.wikimedia.org/wikipedia/commons/thumb/d/dd/Naheulband_%C3%A0_Polymanga_-_03.jpg/960px-Naheulband_%C3%A0_Polymanga_-_03.jpg"
];

$dbh = db_connect();
exercice1_connectToDatabase($dbh);
exercice2_insertInDatabase($dbh, $group );
exercice3_updateInDatabase($dbh, $group["nom"], $updated_fields);
exercice4_deleteInDatabase($dbh, $group["nom"]);

echo "All CRUD operations are done, congrats !";

?>
