<?php
namespace App\Models;

use stdClass;

class Testimonial extends Model{
   
    public function viewTestimonials(): array 
    {
        return $this->selectAll("SELECT * FROM testimonial");
    }

    public function createTestimonial(array $data): bool
    {
       return $this->executeCUD("INSERT INTO testimonial VALUES(?,?,?,?,?,?)",$data);
    }

    public function updateTestimonial(array $data): bool
    {
        return $this->executeCUD("UPDATE testimonial SET name_testimonial = ? , profession_testimonial=? , description_testimonial=?, image_testimonial=? where id_testimonial=?",$data);
    }

    public function checkNameTestimonialExist(string $name_testimonial) :?stdClass
    {
        return $this->selectOne("SELECT * FROM testimonial WHERE name_testimonial = ?",[$name_testimonial]);
    }

    public function deleteTestimonial($id_testimonial): bool
    {
        return $this->executeCUD("DELETE FROM testimonial  WHERE id_testimonial = ?",[$id_testimonial]);
    }
}