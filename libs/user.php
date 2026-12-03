<?php

function loginUser(PDO $pdo, string $email, string $password):bool
{
    $query = $pdo->prepare("SELECT * FROM user WHERE email = :email");
    $query->bindValue(":email", $email);
    $query->execute();

    $user = $query->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        return True;
    } else {
        return False;
    }    
}
