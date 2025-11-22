<?php 
namespace App\Models;

use stdClass;

class Student extends Person{
    public string $id_student;
    public string $study_level_student;
    public string $last_school_student;
    public bool $statut_student;
    public string $picture_student;
    public string $registration_date_student;


    public function createStudent(array $data): bool
    {
        return $this->executeCUD("INSERT INTO student VALUES(?,?,?,?,?,?,?)",$data);
    }

    public function updateStudent(array $data): bool
    {
        return $this->executeCUD("UPDATE student SET study_level_student = ? , last_school_student = ?, picture_student = ?  WHERE id_student = ?",$data);
    }

    public function findStudentByID(string $id_student) :?stdClass
    {
        return $this->selectOne("SELECT * FROM student WHERE id_student = ?",[$id_student]);
    }

    public function findStudentByIdPerson(string $id_person) :?stdClass
    {   
        return $this->selectOne("SELECT * FROM student WHERE id_person = ?",[$id_person]);
    }

    public function findAllStudent(): array 
    {
        return $this->selectAll("SELECT * FROM student NATURAL JOIN personn ORDER BY registration_date_student DESC");
    }

    public function countStudent(): int 
    {
        return $this->countRows("SELECT count(*) as count FROM student");
    }

    function generateIdStudent()
    {
        do {
            $id_student = $this->generateID("E");
            $existingId = $this->findStudentByID($id_student);
        } while ($existingId !== null);
    
        return $id_student;
    }

    public function deleteStudent(string $id_student): bool
    {
        return $this->executeCUD("DELETE FROM student  WHERE id_student = ?",[$id_student]);
    }


    
    /**
     * saveRequestAdmission
     * sauvegarde les requetes d'admission
     *
     * @param  mixed $data
     * @return bool
     */
    public function saveRequestAdmission(array $data): bool
    {
        return $this->executeCUD("INSERT INTO admission_request VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)",$data);
    }

    public function findAllRequestAdmission(): array 
    {
        return $this->selectAll("SELECT a.*, v.name_vaction, p.name_program
        FROM admission_request a
        INNER JOIN vacation v ON a.id_vacation = v.id_vacation
        INNER JOIN program p ON a.id_program = p.id_program ORDER BY a.registration_date_admission_request DESC");
    }

    public function findRequestAdmissionById($id_admission_request ):?stdClass
    {
        return $this->selectOne("SELECT a.*, v.name_vaction, p.name_program
        FROM admission_request a
        INNER JOIN vacation v ON a.id_vacation = v.id_vacation
        INNER JOIN program p ON a.id_program = p.id_program
        WHERE a.id_admission_request =?",[$id_admission_request]);
    }

    function generateIdRequest()
    {
        do {
            $id_admission_request = rand(100, 99999); // Génère un nombre aléatoire entre 1000 et 9999
            $existingId = $this->findRequestAdmissionById($id_admission_request);
        } while ($existingId !== null);

        return $id_admission_request;
    }


    public function countRequestAdmission(): int 
    {
        return $this->countRows("SELECT count(*) as count FROM admission_request");
    }

    public function deleteRequestAdmission(string $id_admission_request): bool
    {
        return $this->executeCUD("DELETE FROM admission_request  WHERE id_admission_request = ?",[$id_admission_request]);
    }

    function generateIdAffiliate()
    {
        do {
            $id_affiliation_student = rand(100, 99999); // Génère un nombre aléatoire entre 1000 et 9999
            $existingId = $this->findAffiliationByID($id_affiliation_student);
        } while ($existingId !== null);

        return $id_affiliation_student;
    }

    public function affiliateStudent(array $data): bool
    { 
        return $this->executeCUD("INSERT INTO affiliation_student VALUES(?,?,?,?,?,?)",$data);
    }


    public function findAffiliationByStudent($id_student,$id_program) :?stdClass
    {
        return $this->selectOne("SELECT * FROM affiliation_student WHERE id_student = ? AND id_program = ?",[$id_student, $id_program]);
    }

    public function findAffiliationByID($id_affiliation_student) :?stdClass
    {
        return $this->selectOne("SELECT * FROM affiliation_student WHERE id_affiliation_student = ?",[$id_affiliation_student]);
    }

    public function findStudentByaffiliation($id_student,$id_program,$id_group_session) :?stdClass
    {
        return $this->selectOne(
            "SELECT 
            af.id_student,
            CONCAT(pe.first_name_person, ' ', pe.last_name_person) AS student_name,
            pr.name_program,
            sp.start_session,
            va.name_vaction,
            gr.group_session_number,
            af.enabled_student,
            af.id_affiliation_student,
            af.registration_date_affiliation
            FROM affiliation_student af
            INNER JOIN student s ON af.id_student = s.id_student
            INNER JOIN personn pe ON s.id_person = pe.id_person
            INNER JOIN group_session gr ON af.id_group_session = gr.id_group_session
            INNER JOIN session_promotion sp ON sp.id_session_promo = gr.id_session_promo
            INNER JOIN vacation va ON va.id_vacation = gr.id_vacation
            INNER JOIN program pr ON af.id_program = pr.id_program
            WHERE af.id_student=? AND af.id_program=? AND af.id_group_session=?",[$id_student, $id_program,$id_group_session]);
    }

    public function findAffiliationByGroup($id_program,$id_group_session) :?stdClass
    {
        return $this->selectOne(
            "SELECT 
            pr.name_program,
            sp.start_session,
            va.name_vaction,
            gr.group_session_number,
            af.registration_date_affiliation
            FROM affiliation_student af
            INNER JOIN group_session gr ON af.id_group_session = gr.id_group_session
            INNER JOIN session_promotion sp ON sp.id_session_promo = gr.id_session_promo
            INNER JOIN vacation va ON va.id_vacation = gr.id_vacation
            INNER JOIN program pr ON af.id_program = pr.id_program
            WHERE  af.id_program=? AND af.id_group_session=?",[$id_program,$id_group_session]
        );
    }





    public function findAllAffiliationStudent(): array 
    {
        return $this->selectAll("SELECT 
        af.id_student,
        CONCAT(pe.first_name_person, ' ', pe.last_name_person) AS student_name,
        pr.name_program,
        sp.start_session,
        va.name_vaction,
        gr.group_session_number,
        af.enabled_student,
        af.id_affiliation_student,
        af.registration_date_affiliation
        FROM affiliation_student af
        INNER JOIN student s ON af.id_student = s.id_student
        INNER JOIN personn pe ON s.id_person = pe.id_person
        INNER JOIN group_session gr ON af.id_group_session = gr.id_group_session
        INNER JOIN session_promotion sp ON sp.id_session_promo = gr.id_session_promo
        INNER JOIN vacation va ON va.id_vacation = gr.id_vacation
        INNER JOIN program pr ON af.id_program = pr.id_program");
    }

    public function findAllAffiliationByStudent($id_student): array 
    {
       return $this->selectAll("SELECT 
        af.id_student,
        pr.name_program,
        sp.start_session,
        va.name_vaction,
        gr.group_session_number,
        af.enabled_student,
        af.id_affiliation_student,
        af.registration_date_affiliation
        FROM affiliation_student af
        INNER JOIN student s ON af.id_student = s.id_student
        INNER JOIN personn pe ON s.id_person = pe.id_person
        INNER JOIN group_session gr ON af.id_group_session = gr.id_group_session
        INNER JOIN session_promotion sp ON sp.id_session_promo = gr.id_session_promo
        INNER JOIN vacation va ON va.id_vacation = gr.id_vacation
        INNER JOIN program pr ON af.id_program = pr.id_program
        WHERE af.id_student=?",[$id_student]);
    }



    public function findAllAffiliationStudentByGroup($id_program,$id_group_session): array 
    {
        return $this->selectAll("SELECT 
        af.id_student,
        CONCAT(pe.first_name_person, ' ', pe.last_name_person) AS student_name
        FROM affiliation_student af
        INNER JOIN student s ON af.id_student = s.id_student
        INNER JOIN personn pe ON s.id_person = pe.id_person
        INNER JOIN group_session gr ON af.id_group_session = gr.id_group_session
        INNER JOIN program pr ON af.id_program = pr.id_program
        WHERE pr.id_program=? AND gr.id_group_session=?",[$id_program,$id_group_session]);
    }

    public function countStudentAffiliationBygroup($id_program,$id_group_session): int 
    {
        return $this->countRows("SELECT COUNT(*) as count FROM affiliation_student WHERE id_program=? AND id_group_session=?",[$id_program,$id_group_session]);
    }

    public function deleteAffiliation(string $id_affiliation_student): bool
    {
        return $this->executeCUD("DELETE FROM affiliation_student  WHERE id_affiliation_student = ?",[$id_affiliation_student]);
    }
}

