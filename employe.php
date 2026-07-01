<?php

function initialisationEmployes(): array
{
    $employes = [
        0 => [
            "nom" => "diouf",
            "prenom" => "amadou",
            "matricule" => "045",
            "departement" => [
                "nom" => "city1",
                "code" => "35"
            ],
            "subordonnes" => [2]
        ],
        1 => [
            "nom" => "diop",
            "prenom" => "fatou",
            "matricule" => "046",
            "departement" => [
                "nom" => "city1",
                "code" => "35"
            ],
            "subordonnes" => [2]
        ],
        2 => [
            "nom" => "faye",
            "prenom" => "moussa",
            "matricule" => "047",
            "departement" => [
                "nom" => "city3",
                "code" => "37"
            ],
            "subordonnes" => []
        ]
    ];

    return $employes;
}

$employes = initialisationEmployes();




function recupererDepartements(array $employes): array
{
    $departements = [];
    $nbEmployes = count($employes);

    for ($i = 0; $i < $nbEmployes; $i++) {
        $departement = $employes[$i]["departement"];
        $dejaPresent = false;
        $nbDepartements = count($departements);

        for ($j = 0; $j < $nbDepartements; $j++) {
            if ($departements[$j]["code"] === $departement["code"]) {
                $dejaPresent = true;
                break;
            }
        }

        if (!$dejaPresent) {
            $departements[] = $departement;
        }
    }

    return $departements;
}

$departements = recupererDepartements($employes);