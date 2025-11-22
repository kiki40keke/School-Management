<?php

namespace App\Controllers;

use App\Lib\Mail;
use App\Models\User;
use App\Models\About;
use App\Lib\GenerateHtml;
use Exception;

class UserC extends PersonC
{
    public function viewRegister()
    {
        $userRepository = new User($this->getDB());
        $allrole = $userRepository->findAllRole();
        $registers = $userRepository->findAllRegister();
        return $this->view('admin.user-mi', compact('allrole', 'registers'));
    }

    /**
     * checkRegister
     * sert a verifier si une personne est deja comme pre utilisateur ou utlisateur
     * @return void
     */
    public function checkRegister()
    {
        $userRepository = new User($this->getDB());
        $email_person = trim(htmlspecialchars(strip_tags($_POST['email_person'])));

        if ($email_person == '') {
            echo "false";
        } else {
            $verif = $userRepository->findRegisterByMail($email_person);
            if ($verif != null) {
                echo isset($_POST['emailinverse']) ? "true" : "false";
            } else {
                //   echo isset($_POST['emailinverse']) ? "false" :"true";
                if (isset($_POST['emailinverse'])) {
                    echo "false";
                } else {

                    $userRepository = new User($this->getDB());
                    $user = $userRepository->findUserByMail($email_person);
                    if ($user !== null) {
                        echo "false";
                    } else {
                        echo  "true";
                    }
                }
            }
        }
    }



    public function checkCodeRegister()
    {
        $email_person = trim(htmlspecialchars(strip_tags($_POST['email_person'])));
        $code = trim(htmlspecialchars(strip_tags($_POST['code'])));

        if ($email_person == '' || $code == '') {
            echo "false";
        } else {
            $userRepository = new User($this->getDB());
            $verif = $userRepository->findRegisterByCode($email_person, $code);
            if ($verif !== null) {
                echo "true";
            } else {
                echo  "false";
            }
        }
    }



    function addRegister()
    {
        $errorMSG = "";

        $errorMSG = $this->verifRegister($errorMSG);
        if (empty($errorMSG)) {
            $userRepository = new User($this->getDB());
            $code = rand(100000, 999999);
            $id_role = trim(htmlspecialchars(strip_tags($_POST['id_role'])));
            $email_person = trim(htmlspecialchars(strip_tags($_POST['email_person'])));
            $verif = $userRepository->saveRegister([null, $email_person, $id_role, $code, $this->currentDate]);

            if ($verif) {
                $aboutRepository = new About($this->getDB());
                $socialmedia = $aboutRepository->viewSocialMedia();
                $mailRepository = new Mail();
                $generateHtml = new GenerateHtml();
                $confirm_subject = "Code d'accès à l'application web ETA";
                $confirm_body = $generateHtml->getConfirmUserAdmin($code, $id_role, $socialmedia);
                $mailRepository->sendMailByCustomer($confirm_subject, $confirm_body, $email_person);
            }
            return $this->messageCUD($verif, 'un email a ete envoye a cette pre-utilisateur', 'Insertion échoué pour des raisons systématiques');
        } else {
            return $this->messageCUD(false, '', $errorMSG);
        }
    }

    public function verifRegister($errorMSG)
    {
        if (empty($_POST["id_role"])) {
            $errorMSG .= "<li>chossisez un role</li>";
        }
        if (empty($_POST["email_person"])) {
            $errorMSG .= "<li>chossisez une personne</li>";
        }
        return $errorMSG;
    }

    function deleteRegister()
    {
        $userRepository = new User($this->getDB());
        $id_user = trim(htmlspecialchars(strip_tags($_POST['id_user'])));
        $verif = $userRepository->deleteRegister($id_user);
        return $this->messageCUD($verif, 'Pre-utilisateur supprimmer avec succès', '');
    }

    public function viewAuthRegister()
    {
        $isAuthenticated = isset($_SESSION['auth']) && $_SESSION['auth'] === "true";
        if ($isAuthenticated) {
            session_destroy();
        }
        return $this->view('auth.auth_user');
    }

    public function viewAuthUser()
    {
        session_destroy();
        return $this->view('auth.login');
    }

    public function viewForgotPassord()
    {
        $isAuthenticated = isset($_SESSION['auth']) && $_SESSION['auth'] === "true";
        if ($isAuthenticated) {
            $this->Redirection($this->generatepath('admin'));
        }
        return $this->view('auth.forgort');
    }

    public  function viewUpdateUser()
    {
        return $this->view('admin.userupdate');
    }
    public function checkMailUser()
    {
        $email_person = trim(htmlspecialchars(strip_tags($_POST['email_person'])));
        if ($email_person == '') {
            echo "false";
        } else {
            $userRepository = new User($this->getDB());
            $user = $userRepository->findUserByMail($email_person);
            if ($user !== null) {
                echo "true";
            } else {
                echo  "false";
            }
        }
    }


    public function checkPseudo()
    {
        $username = isset($_POST['username']) ?  trim(htmlspecialchars($_POST['username'], ENT_QUOTES, 'UTF-8')) : '';
        $v_username = isset($_POST['v_username']) ?  trim(htmlspecialchars($_POST['v_username'], ENT_QUOTES, 'UTF-8')) : '';

        if ($username === $v_username) {
            echo "true";
            return;
        } else {
            $userRepository = new User($this->getDB());
            $verif = $userRepository->findUserByPseudo($username);
            if ($verif != null) {
                echo isset($_POST['pseudoinverse']) ? "true" : "false";
            } else {
                echo isset($_POST['pseudoinverse']) ? "false" : "true";
            }
        }
    }

    public function checkPass()
    {
        $password = trim(htmlspecialchars($_POST['password'], ENT_QUOTES, 'UTF-8'));
        $uppercase = preg_match('@[A-Z]@', $password);
        $lowercase = preg_match('@[a-z]@', $password);
        $number = preg_match('@[0-9]@', $password);
        $specialChars = preg_match('@[^\w]@', $password);

        if (!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8) {
            echo "false";
        } else {
            echo "true";
        }
    }

    public function viewAllUser()
    {
        $userRepository = new User($this->getDB());
        $alluser = $userRepository->findAllUser();
        return $this->view('admin.user', compact('alluser'));
    }

    public function showSingleUser($id_user)
    {
        $userRepository = new User($this->getDB());
        $user = $userRepository->findUser($id_user);
        if ($user == null) {
            $this->Redirection($this->generatepath('admin-all-user'));
        } else {
            $id_role = $user->id_role;
            $id_person = $user->id_person;
            $member = $this->checkperson($id_role, $id_person);
            if ($id_role === 'A') {
                $picture = $member->picture_admin;
            } else if ($id_role === 'M') {
                $picture = $member->picture_emp;
            } else {
                $picture = null;
            }

            $permissions=$userRepository->findAllPermissionByUser($user->id_user);

            $this->view('admin.userSingle', compact('user', 'picture','permissions'));
        }
    }


    public  function  addUser()
    {
        $errorMSG = "";
        $errorMSG = $this->verifUser($errorMSG);

        if (empty($errorMSG)) {
            $email_person = trim(htmlspecialchars(strip_tags($_POST['email_person'])));
            $username = trim(htmlspecialchars(strip_tags($_POST['username'])));
            $password = trim(htmlspecialchars(strip_tags($_POST['password'])));
            $password = password_hash($password, PASSWORD_DEFAULT);

            $userRepository = new User($this->getDB());
            $mail = $userRepository->findPersonByEmail($email_person);
            $register = $userRepository->findRegisterByMail($email_person);
            if ($mail === null) {
                return $this->messageCUD(false, '', 'email inrouvable');
            } elseif ($register === null) {
                return $this->messageCUD(false, '', 'email inrouvable');
            } else {
                $remember_token = bin2hex(random_bytes(32));
                $result = $userRepository->saveUser([null, $mail->id_person, $username, $password, $register->id_role, $remember_token, true, $this->currentDate]);
                if ($result) {
                    $userRepository->deleteRegister($register->id_user);
                    return $this->messageCUD(true, 'Vous êtes enregistré, vous pouvez vous connecter', '');
                } else {
                    return $this->messageCUD(false, '', 'erreur');
                }
            }
        } else {
            return $this->messageCUD(false, '', $errorMSG);
        }
    }

    public function updateStatutUser() {
       (int) $statut = isset($_POST['statut']) ?  trim(htmlspecialchars($_POST['statut'], ENT_QUOTES, 'UTF-8')) : 0;
      (int)  $id_user = isset($_POST['id_user']) ?  trim(htmlspecialchars($_POST['id_user'], ENT_QUOTES, 'UTF-8')) : 0;

        $userRepository = new User($this->getDB());

        $result = $userRepository->updateStatutUser(array($statut,$id_user));

        $this->messageCUD($result, 'Etat modifier', 'Etat non modifier');
    }

    public  function updatePseudo()
    {
        if (empty($_POST["username"])) {
            return $this->messageCUD(false, '', 'chossisez un pseudo');
        } else {
            $username = trim(htmlspecialchars(strip_tags($_POST['username'])));
            $id_user = trim(htmlspecialchars(strip_tags($_POST['id_user'])));
            $userRepository = new User($this->getDB());
            $verif = $userRepository->updatePseudo([$username, $id_user]);
            return $this->messageCUD($verif, 'Modification du Pseudo avec Succes', 'Modification echouer');
        }
    }

    public  function updatePassword()
    {
        if (empty($_POST["password"])) {
            return $this->messageCUD(false, '', 'chossisez un mot de passe');
        } else {
            $password = trim(htmlspecialchars(strip_tags($_POST['password'])));
            $id_user = trim(htmlspecialchars(strip_tags($_POST['id_user'])));
            $password = password_hash($password, PASSWORD_DEFAULT);
            $remember_token = bin2hex(random_bytes(32));
            $userRepository = new User($this->getDB());
            $verif = $userRepository->updatePassword([$password, $remember_token, $id_user]);
            return $this->messageCUD($verif, 'Modification du mot de passe avec Succes', 'Modification echouer');
        }
    }

    public  function verifPass()
    {
        $v_password = trim(htmlspecialchars(strip_tags($_POST['v_password'])));
        $id_user = trim(htmlspecialchars(strip_tags($_POST['id_user'])));

        $userRepository = new User($this->getDB());
        $user = $userRepository->findUser($id_user);
        $dbPassword = $user->password;
        if (password_verify($v_password, $dbPassword)) {
            echo  "true";
        } else {
            echo  "false";
        }
    }
    public function verifConfirmCode()
    {
        $email_person = trim(htmlspecialchars(strip_tags($_POST['email_person'])));
        $code = trim(htmlspecialchars(strip_tags($_POST['code'])));
        $userRepository = new User($this->getDB());
        $user = $userRepository->findUserByMail($email_person);
        if ($user !== null) {
            $id_user = $user->id_user;
            $confirm = $userRepository->findUserComfirmByCode($id_user, $code);
            if ($confirm !== null) {
                echo "true";
            } else {
                echo "false";
            }
        } else {
            echo "false";
        }
    }
    public  function sendCodeForget()
    {
        $email_person = trim(htmlspecialchars(strip_tags($_POST['email_person'])));
        $userRepository = new User($this->getDB());
        $user = $userRepository->findUserByMail($email_person);
        if ($user !== null) {
            $id_user = $user->id_user;
            $id_role = $user->id_role;
            $this->confirmCodeAdminForget($email_person, $id_user, $id_role);
            $this->messageCUD(true, 'code envoye', '', false);
        } else {
            $this->messageCUD(false, '', 'code non envoye');
        }
    }

    public function resetPassword()
    {
        $email_person = trim(htmlspecialchars(strip_tags($_POST['email_person'])));
        $password = trim(htmlspecialchars(strip_tags($_POST['password'])));
        $userRepository = new User($this->getDB());
        $user = $userRepository->findUserByMail($email_person);
        if ($user !== null) {
            $id_user = $user->id_user;
            $password = password_hash($password, PASSWORD_DEFAULT);
            $remember_token = bin2hex(random_bytes(32));
            $userRepository->deleteCodeForget($id_user);
            $verif = $userRepository->updatePassword([$password, $remember_token, $id_user]);
            $this->messageCUD($verif, 'Modification du mot de passe avec Succes', 'Modification echouer', false);
        } else {
            $this->messageCUD(false, '', 'erreur');
        }
    }

    private function  confirmCodeAdminForget($email_person, $id_user, $id_role)
    {
        $code = rand(100000, 999999);
        $userRepository = new User($this->getDB());
        $userRepository->deleteCodeForget($id_user);
        $result = $userRepository->saveCodeForget([null, $id_user, $code]);
        if ($result) {
            $aboutRepository = new About($this->getDB());
            $media = $aboutRepository->viewSocialMedia();
            $contact = $aboutRepository->viewContact();
            $mailRepository = new Mail();
            $generateHtml = new GenerateHtml();
            $confirm_subject = " Code de réinitialisation de mot de passe ETA";
            $confirm_body = $generateHtml->getConfirmCodeForgetAdmin($code, $id_role, $media, $contact);
            $mailRepository->sendMailByCustomer($confirm_subject, $confirm_body, $email_person);
        }
    }

    public function verifUser($errorMSG)
    {
        if (empty($_POST["username"])) {
            $errorMSG .= "<li>chossisez un pseudo</li>";
        }
        if (empty($_POST["password"])) {
            $errorMSG .= "<li>chossisez un mot de passe</li>";
        }
        return $errorMSG;
    }

    /**
     * @throws Exception
     */
    public function loginUser()
    {
        $errorMSG = "";
        $errorMSG = $this->verifUser($errorMSG);
        if (empty($errorMSG)) {
            $username = trim(htmlspecialchars(strip_tags($_POST['username'])));
            $password = trim(htmlspecialchars(strip_tags($_POST['password'])));
            $userRepository = new User($this->getDB());
            $user = $userRepository->findUserByPseudo($username);
            if ($user !== null) {
                $dbPassword = $user->password;
                if (password_verify($password, $dbPassword)) {
                    if ($user->statut) {
                        $_SESSION['auth'] = "true";
                        $_SESSION['user'] = $user->id_user;
                        $_SESSION['token'] = $user->token;
                        echo  "true";
                    }
                    else{
                        echo "false";
                    }
                } else {
                    echo "false";
                }
            } else {
                echo "false";
            }
        } else {
            echo "false";
        }
    }

    public  function logoutUser()
    {
        session_destroy();
        return $this->Redirection($this->generatepath('admin'));
    }

    public function checkPermissionUser()
    {
        $page_name = isset($_POST['page_name']) ?  trim(htmlspecialchars($_POST['page_name'], ENT_QUOTES, 'UTF-8')) : '';
        $id_user = isset($_POST['id_user']) ?  trim(htmlspecialchars($_POST['id_user'], ENT_QUOTES, 'UTF-8')) : 0;

        $userRepository = new User($this->getDB());
        $verif = $userRepository->findPermissionByURl($page_name, $id_user);
        if ($verif != null) {
            echo  "false";
        } else {
            echo  "true";
        }
    }

    public function verifPermissionsUser($errorMSG)
    {
        if (empty($_POST["page_name"])) {
            $errorMSG .= "<li>chossisez une page</li>";
        }
        if (empty($_POST["id_user"])) {
            $errorMSG .= "<li>chossisez unutlisateur</li>";
        }
        return $errorMSG;
    }

    public function addPermissionUser()
    {
        $errorMSG = "";
        $errorMSG = $this->verifPermissionsUser($errorMSG);

        if (empty($errorMSG)) {
            $page_name = isset($_POST['page_name']) ?  trim(htmlspecialchars($_POST['page_name'], ENT_QUOTES, 'UTF-8')) : '';
            $id_user = isset($_POST['id_user']) ?  trim(htmlspecialchars($_POST['id_user'], ENT_QUOTES, 'UTF-8')) : 0;
            $can_cud = isset($_POST['can_cud']) ?  1 : 0;

            $userRepository = new User($this->getDB());
            $result = $userRepository->savePermissionUser(array(null, $id_user, $page_name, $can_cud));

             $this->messageCUD($result, 'Permision ajouter', 'Permision non ajouter');
        } else {
             $this->messageCUD(false, '', $errorMSG);
        }
    }

    public function editPermissionUser() {
        $id_permission = isset($_POST['id_permission']) ?  trim(htmlspecialchars($_POST['id_permission'], ENT_QUOTES, 'UTF-8')) : 0;
        $can_cud = isset($_POST['can_cud']) ?  1 : 0;

        $userRepository = new User($this->getDB());

        $result = $userRepository->updatePermissionUser(array($can_cud,$id_permission));

        $this->messageCUD($result, 'Permision modifier', 'Permision non modifier');
    }

    public function deletePermissionUser() {
        $id_permission = isset($_POST['id_permission']) ?  trim(htmlspecialchars($_POST['id_permission'], ENT_QUOTES, 'UTF-8')) : 0;

        $userRepository = new User($this->getDB());

        $result = $userRepository->deletePermissionUser($id_permission);

        $this->messageCUD($result, 'Permision supprimer', 'Permision non supprimer');
    }
}
