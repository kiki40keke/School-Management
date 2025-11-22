<?php 
namespace App\Models;

use stdClass;

class User extends Person{

    public function findAllUser(): array
    {
        return $this->selectAll("SELECT rg.*,CONCAT(p.first_name_person, ' ', p.last_name_person) AS person_name,ro.role
        FROM users rg
        INNER JOIN role_user ro ON rg.id_role = ro.id_role
        INNER JOIN personn p ON rg.id_person = p.id_person");
    }

    public function findAllRole(): array
    {
        return $this->selectAll("SELECT * FROM role_user");
    }

    public function findUser($id_user) : ?stdClass {
        return $this->selectOne("SELECT rg.*,CONCAT(p.first_name_person, ' ', p.last_name_person) AS person_name,ro.role
        FROM users rg
        INNER JOIN role_user ro ON rg.id_role = ro.id_role
        INNER JOIN personn p ON rg.id_person = p.id_person
        WHERE rg.id_user=?",[$id_user]);
    }


    public function findUserByPseudo($username) : ?stdClass {
        return $this->selectOne("SELECT * FROM users WHERE username=?",[$username]);
    }

    public function findUserByMail($email_person) : ?stdClass{
        return $this->selectOne("SELECT u.*,p.email_person
        FROM users u
        INNER JOIN personn p ON u.id_person = p.id_person
        WHERE p.email_person=?",[$email_person]);
    }


    public function updateStatutUser(array $data) : bool {
        return $this->executeCUD("UPDATE  users  set statut=? WHERE id_user=?",$data);
    }

    public function updatePseudo(array $data) : bool {
        return $this->executeCUD("UPDATE  users  set username=? WHERE id_user=?",$data);
    }

    public function updatePassword(array $data) : bool {
        return $this->executeCUD("UPDATE  users  set password=?,token=? WHERE id_user=?",$data);
    }

    public function saveUser(array $data): bool
    {
        return $this->executeCUD("INSERT INTO users VALUES(?,?,?,?,?,?,?,?)",$data);
    }

    public function countUser(): int 
    {
        return $this->countRows("SELECT count(*) as count FROM users");
    }

    public function deleteUser(int $id_user): bool
    {
        return $this->executeCUD("DELETE FROM users WHERE id_user=?",[$id_user]);
    }

    public function findAllRegister(): array
    {
        return $this->selectAll("SELECT rg.*,CONCAT(p.first_name_person, ' ', p.last_name_person) AS person_name,ro.role
        FROM register_user rg
        INNER JOIN role_user ro ON rg.id_role = ro.id_role
        INNER JOIN personn p ON rg.email_person = p.email_person");
    }

    public function findRegisterByMail($email_person) : ?stdClass {
        return $this->selectOne("SELECT * FROM register_user WHERE email_person=?",[$email_person]);
    }

    public function saveRegister(array $data): bool
    {
        return $this->executeCUD("INSERT INTO register_user VALUES(?,?,?,?,?)",$data);
    }

    public function deleteRegister(int $id_user): bool
    {
        return $this->executeCUD("DELETE FROM register_user WHERE id_user=?",[$id_user]);
    }

    public function findRegisterByCode($email_person,$code) : ?stdClass {
        return $this->selectOne("SELECT * FROM register_user WHERE email_person=? AND code=?",[$email_person,$code]);
    }

    public function saveCodeForget(array $data): bool
    {
        return $this->executeCUD("INSERT INTO user_confirm VALUES(?,?,?)",$data);
    }

    public function deleteCodeForget(int $id_user): bool
    {
        return $this->executeCUD("DELETE FROM user_confirm WHERE id_user=?",[$id_user]);
    }

    public function findUserComfirmByCode($id_user,$code) : ?stdClass {
        return $this->selectOne("SELECT * FROM user_confirm WHERE id_user=? AND code=?",[$id_user,$code]);
    }

    public function findPermissionByURl($page_name,$id_user) : ?stdClass {
        return $this->selectOne("SELECT * FROM user_permission WHERE page_name=? and id_user=?",[$page_name,$id_user]);
    }

    public function savePermissionUser(array $data): bool
    {
        return $this->executeCUD("INSERT INTO user_permission VALUES(?,?,?,?)",$data);
    }

    public function findAllPermissionByUser($id_user): array
    {
        return $this->selectAll("SELECT * FROM user_permission WHERE id_user=?",[$id_user]);
    }

    public function updatePermissionUser(array $data) : bool {
        return $this->executeCUD("UPDATE  user_permission  set can_cud=? WHERE id_permission=?",$data);
    }

    public function deletePermissionUser(int $id_permission): bool
    {
        return $this->executeCUD("DELETE FROM user_permission WHERE id_permission=?",[$id_permission]);
    }
}