<?php

namespace Tests\Unit;

use App\Config\Database;
use App\Models\Agence;
use PDO;
use PHPUnit\Framework\TestCase;

class AgenceTest extends TestCase
{
  private PDO $pdo;
  private Agence $agenceModel;

  protected function setUp(): void
  {
    $this->pdo = Database::getConnection();
    $this->pdo->beginTransaction();
    $this->agenceModel = new Agence();
  }

  protected function tearDown(): void
  {
    $this->pdo->rollBack();
  }

  public function testCreateInsertsAgence(): void
  {
    $id = $this->agenceModel->create('Test Ville');
    $agence = $this->agenceModel->find($id);

    $this->assertNotFalse($agence);
    $this->assertSame('Test Ville', $agence['nom_agence']);
  }

  public function testUpdateModifiesAgence(): void
  {
    $id = $this->agenceModel->create('Ancien Nom');
    $this->agenceModel->update($id, 'Nouveau Nom');

    $agence = $this->agenceModel->find($id);
    $this->assertSame('Nouveau Nom', $agence['nom_agence']);
  }

  public function testDeleteRemovesAgence(): void
  {
    $id = $this->agenceModel->create('A Supprimer');
    $this->agenceModel->delete($id);

    $this->assertFalse($this->agenceModel->find($id));
  }
}