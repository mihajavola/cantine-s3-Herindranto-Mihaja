<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});
 
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...
    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    //verification base
    $db = Database::connexion();
    $message = null;
    $type = 'erreur';

    // R1 : Verifier  nom
    if ($client == '' || strlen($client) > 40) {
        $message = "R1 : Nom invalide.";
    }

    // R1 : Verifier les couverts
    elseif (!is_numeric($couverts)) {
        $message = "R1 : Les couverts doivent etre un nombre.";
    }

    elseif ($couverts != (int)$couverts) {
        $message = "R1 : Les couverts doivent etre un entier.";
    }

    elseif ($couverts < 1) {
        $message = "R1 : Minimum 1 couvert.";
    }

    elseif ($couverts > 50) {
        $message = "R1 : Maximum 50 couverts.";
    }
    // R1 : Verifier le menu
    else {
        $requete = $db->prepare("SELECT * FROM menus WHERE code = ?");
        $requete->execute([$menu]);

        if ($requete->fetch() == false) {
            $message = "R1 : Menu inexistant.";
        }
    }

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
