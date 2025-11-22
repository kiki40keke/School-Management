<?php
namespace App\Models;


class Galery extends Model{
    public int $id_picture_galery;
    public string $title_picture_galery;
    public string $picture_galery;
    public string $registration_date_picture_galery;


    public function addPicture(array $data): bool
    {
        return $this->executeCUD("INSERT INTO galery VALUES(?,?,?,?)",$data);
    }

    public function findAllGalery(): array
    {
        return $this->selectAll("SELECT * FROM galery ORDER BY  RAND()");
    }

    public function findAllGaleryLimit(): array
    {
        return $this->selectAll("SELECT * FROM galery ORDER BY RAND() LIMIT 0,6");
    }



    public function updateGalery($title_picture_galery,$id_picture_galery): bool
    {
        return $this->executeCUD("UPDATE galery SET title_picture_galery = ?  WHERE id_picture_galery = ?",[$title_picture_galery,$id_picture_galery]);
    }

    public function deleteGalery(int $id_picture_galery): bool
    {
        return $this->executeCUD("DELETE FROM galery  WHERE id_picture_galery = ?",[$id_picture_galery]);
    }
}