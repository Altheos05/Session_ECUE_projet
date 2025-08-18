<?php

class MoteurRegles {
    private $pdo;
    private $regles;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->chargerRegles();
    }

    private function chargerRegles() {
        $stmt = $this->pdo->query('
            SELECT r.id, r.code, r.message_echec, c.champ, c.operateur, c.valeur
            FROM regles r
            JOIN regle_conditions c ON r.id = c.regle_id
            WHERE r.est_active = TRUE
        ');
        $this->regles = $stmt->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_ASSOC);
    }

    public function evaluerDemande(array $demande) {
        $resultats = [
            'succes' => [],
            'echecs' => []
        ];

        foreach ($this->regles as $regleId => $conditions) {
            $codeRegle = $conditions[0]['code'];
            $messageEchec = $conditions[0]['message_echec'];
            $estConforme = true;

            // Logique spéciale pour les quotas
            if ($codeRegle === 'QUOTA_PANNEAUX_SOLAIRES') {
                if ($this->verifierQuotaSolaire($demande)) {
                    $resultats['succes'][] = $codeRegle;
                } else {
                    $resultats['echecs'][] = ['regle' => $codeRegle, 'message' => $messageEchec];
                }
                continue; // Passer à la règle suivante
            }

            // Logique générale pour les conditions
            foreach ($conditions as $condition) {
                if (!$this->verifierCondition($demande, $condition)) {
                    $estConforme = false;
                    break; // Une condition échoue, la règle échoue
                }
            }

            if ($estConforme) {
                $resultats['succes'][] = $codeRegle;
            } else {
                $resultats['echecs'][] = ['regle' => $codeRegle, 'message' => $messageEchec];
            }
        }

        return $resultats;
    }

    private function verifierCondition(array $demande, array $condition) {
        $champ = $condition['champ'];
        $operateur = $condition['operateur'];
        $valeur = $condition['valeur'];

        if (!isset($demande[$champ])) {
            return false; // Le champ n'existe pas dans la demande
        }

        $valeurDemande = $demande[$champ];

        switch ($operateur) {
            case '<': return $valeurDemande < $valeur;
            case '<=': return $valeurDemande <= $valeur;
            case '>': return $valeurDemande > $valeur;
            case '>=': return $valeurDemande >= $valeur;
            case '==': return $valeurDemande == $valeur;
            case '!=': return $valeurDemande != $valeur;
            case 'CONTAINS': return strpos(strtolower($valeurDemande), strtolower($valeur)) !== false;
            case 'NOT_CONTAINS': return strpos(strtolower($valeurDemande), strtolower($valeur)) === false;
            default: return false;
        }
    }

    // Logique spécifique pour le quota (exemple)
    private function verifierQuotaSolaire(array $demande) {
        // On vérifie que la demande contient "panneaux solaires"
        if (strpos(strtolower($demande['description']), 'panneaux solaires') === false) {
            return true; // La règle ne s'applique pas
        }

        // On compte combien de demandes validées cette année contiennent "panneaux solaires"
        $stmt = $this->pdo->prepare('
            SELECT COUNT(*) FROM demandes 
            WHERE statut = \'validé\' 
            AND YEAR(cree_le) = YEAR(CURDATE())
            AND description LIKE ?
        ');
        $stmt->execute(['%panneaux solaires%']);
        $count = $stmt->fetchColumn();

        $quota = 5; // Quota défini en dur pour l'exemple

        return $count < $quota;
    }
}
