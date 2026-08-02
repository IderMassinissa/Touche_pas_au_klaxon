<?php

namespace Tests\Unit;

use App\Config\Database;
use App\Models\Trajet;
use PDO;
use PHPUnit\Framework\TestCase;

class TrajetTest extends TestCase
{
  private PDO $pdo;
  private Trajet $trajetModel;
  private int $idAgenceA;
  private int $idAgenceB;
  private int $idUser;

  protected function setUp(): void
  {
    $this->pdo = Database::getConnection();
    $this->pdo->beginTransaction();
    $this->trajetModel = new Trajet();

    $this->idUser = (int) $this->pdo->query('SELECT id_utilisateur FROM utilisateur LIMIT 1')->fetchColumn();
    $agences = $this->pdo->query('SELECT id_agence FROM agence LIMIT 2')->fetchAll(PDO::FETCH_COLUMN);
    $this->idAgenceA = (int) $agences[0];
    $this->idAgenceB = (int) $agences[1];
  }

  protected function tearDown(): void
  {
    $this->pdo->rollBack();
  }

  public function testCreateInsertsTrajet(): void
  {
    $id = $this->trajetModel->create([
      'date_heure_depart' => '2030-01-01 10:00:00',
      'date_heure_arrivee' => '2030-01-01 14:00:00',
      'nb_places_total' => 3,
      'id_utilisateur' => $this->idUser,
      'id_agence_depart' => $this->idAgenceA,
      'id_agence_arrivee' => $this->idAgenceB,
    ]);

    $trajet = $this->trajetModel->find($id);

    $this->assertNotFalse($trajet);
    $this->assertSame(3, (int) $trajet['nb_places_total']);
    $this->assertSame(3, (int) $trajet['nb_places_disponibles']);
  }

  public function testUpdateModifiesTrajet(): void
  {
    $id = $this->trajetModel->create([
      'date_heure_depart' => '2030-01-01 10:00:00',
      'date_heure_arrivee' => '2030-01-01 14:00:00',
      'nb_places_total' => 2,
      'id_utilisateur' => $this->idUser,
      'id_agence_depart' => $this->idAgenceA,
      'id_agence_arrivee' => $this->idAgenceB,
    ]);

    $this->trajetModel->update($id, [
      'date_heure_depart' => '2030-02-01 09:00:00',
      'date_heure_arrivee' => '2030-02-01 12:00:00',
      'nb_places_total' => 5,
      'id_agence_depart' => $this->idAgenceB,
      'id_agence_arrivee' => $this->idAgenceA,
    ]);

    $trajet = $this->trajetModel->find($id);

    $this->assertSame(5, (int) $trajet['nb_places_total']);
    $this->assertSame($this->idAgenceB, (int) $trajet['id_agence_depart']);
  }

  public function testDeleteRemovesTrajet(): void
  {
    $id = $this->trajetModel->create([
      'date_heure_depart' => '2030-01-01 10:00:00',
      'date_heure_arrivee' => '2030-01-01 14:00:00',
      'nb_places_total' => 1,
      'id_utilisateur' => $this->idUser,
      'id_agence_depart' => $this->idAgenceA,
      'id_agence_arrivee' => $this->idAgenceB,
    ]);

    $this->trajetModel->delete($id);

    $this->assertFalse($this->trajetModel->find($id));
  }
}