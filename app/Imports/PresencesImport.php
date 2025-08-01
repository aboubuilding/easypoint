<?php

namespace App\Imports;

use App\Models\Employe;
use App\Models\Presence;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PresencesImport
{
    protected $errors = [];

    public function import($file)
    {
        try {
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true); // clés: A, B, C...

            $headers = [];
            foreach ($rows as $index => $row) {
                if ($index === 1) {
                    // Première ligne = entêtes
                    foreach ($row as $key => $value) {
                        $headers[$key] = strtolower(trim($value));
                    }
                    continue;
                }

                // Associer les clés à l'entête
                $data = [];
                foreach ($headers as $col => $field) {
                    $data[$field] = $row[$col] ?? null;
                }

                $this->processRow($data, $index + 1); // Ligne réelle = index + 1
            }
        } catch (\Exception $e) {
            $this->errors[] = "Erreur globale lors de l'importation : " . $e->getMessage();
        }

        return $this->errors;
    }

    protected function processRow(array $row, int $line)
    {
        try {
            if (empty($row['nom_complet']) || empty($row['date_presence'])) {
                $this->errors[] = "Ligne $line ignorée : nom_complet ou date_presence manquant.";
                return;
            }

            $employe = Employe::firstOrCreate(
                ['nom_complet' => $row['nom_complet']],
                [
                    'etat' => 1,
                    'email' => $row['email'] ?? null,
                    'telephone' => $row['telephone'] ?? null,
                    'poste_id' => $row['poste_id'] ?? null
                ]
            );

            try {
                $datePresence = Carbon::parse($row['date_presence']);
            } catch (\Exception $e) {
                $this->errors[] = "Date invalide ligne $line pour '{$row['nom_complet']}' : " . $e->getMessage();
                return;
            }

            $heureArrivee = null;
            if (!empty($row['heure_arrivee'])) {
                try {
                    $heureArrivee = Carbon::parse($row['heure_arrivee'])->format('H:i:s');
                } catch (\Exception $e) {
                    $this->errors[] = "Heure arrivée invalide ligne $line pour '{$row['nom_complet']}' : " . $e->getMessage();
                }
            }

            $heureDepart = null;
            if (!empty($row['heure_depart'])) {
                try {
                    $heureDepart = Carbon::parse($row['heure_depart'])->format('H:i:s');
                } catch (\Exception $e) {
                    $this->errors[] = "Heure départ invalide ligne $line pour '{$row['nom_complet']}' : " . $e->getMessage();
                }
            }

            Presence::create([
                'employe_id'    => $employe->id,
                'date_presence' => $datePresence,
                'heure_arrivee' => $heureArrivee,
                'heure_depart'  => $heureDepart,
                'etat'          => 1,
            ]);
        } catch (\Exception $e) {
            $this->errors[] = "Erreur ligne $line pour '{$row['nom_complet']}' : " . $e->getMessage();
        }
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
