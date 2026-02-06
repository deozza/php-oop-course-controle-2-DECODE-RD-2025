<?php


namespace App\src\Lib\Commands;

use App\src\Lib\Database\DatabaseConnexion;
use App\src\Lib\Database\Dsn;


class CreateDatabase extends AbstractCommand {
    
    public function execute(): void
    {
        $db = new DatabaseConnexion();
        $dsn = new Dsn();
        $dsn->addHostToDsn()
            ->addPortToDsn();
        $db->setConnexion($dsn);
        $db->getConnexion()->exec("CREATE DATABASE IF NOT EXISTS {$dsn->getDbName()};");
    }

    public function undo(): void
    {
    }

    public function redo(): void
    {
    }
    
}

?>
