<?php 
namespace Core;
use PDO;
class Database
{
    private $connection;
    private $statement;

    public function __construct()
    {  //Initialisation de la connection Pdo
        $dsn = "mysql:host=localhost;port=3306;dbname=test;user=root;";
        $this->connection = new PDO($dsn);
        $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    public function query($query, $params = [])
    {   //preparation de la requete
        $this->statement = $this->connection->prepare($query);
        //Execution de la requete et protection de la requete
        $this->statement->execute($params);
        //retourne l'objet actuelle
        return $this; 
        //to continue to chaining method on it after a query being execute;
    }

    public function get()
    {
        return $this->statement->fetchAll();
    }
    public function find()
    {
        return $this->statement->fetch();
    }

    public function findOrFail()
    {
        $result =  $this->find();
        if (! $result) {
            abort();
        }
        return $result;
    }
}
