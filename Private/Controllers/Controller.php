<?php

namespace App\Controllers;

use App\Models\Session;
use App\Models\User;
use DateTime;
use AltoRouter;
use App\Models\About;
use App\Lib\DatabaseConnection;
use Exception;
use JetBrains\PhpStorm\NoReturn;

abstract class Controller
{
    protected DatabaseConnection $db;
    protected AltoRouter $router;
    protected string $timezone;
    protected string $currentDate;
    protected int $iduser = 8000;
    protected mixed $url;
    public  $can_cud;
    public function __construct(DatabaseConnection $db, AltoRouter $router, mixed $url)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->db = $db;
        $this->router = $router;
        $this->timezone = 'America/Port-au-Prince';

        date_default_timezone_set($this->timezone);
        $this->currentDate = date('Y-m-d H:i:s');
        $this->url = $url;
    }

    /**
     * @param mixed $value
     * @param mixed $selectedValue
     * @param string $radios
     * @param $name
     * @param mixed $label
     * @return string
     */
    public function getStr(mixed $value, mixed $selectedValue, string $radios, $name, mixed $label): string
    {
        $isChecked = $value === $selectedValue ? 'checked' : '';

        $radios .= '<div class="icheck-primary d-inline">';
        $radios .= '<input type="radio" id="radio' . htmlspecialchars($value) . '" value="' . htmlspecialchars($value) . '" name="' . htmlspecialchars($name) . '" ' . $isChecked . '>';
        $radios .= '<label for="radio' . htmlspecialchars($value) . '">' . htmlspecialchars($label) . '</label>';
        $radios .= '</div>' . PHP_EOL;
        return $radios;
    }

    protected function view(string $path, ?array $params = null): void

    {
        $aboutRepository = new About($this->getDB());
        (int) $switch = $this->isAdmin();
        if ($switch === 1) {
            $isAuthenticated = isset($_SESSION['auth']) && $_SESSION['auth'] === "true";
            if ($isAuthenticated) {
                session_destroy();
            }
            $contact = $aboutRepository->viewContact();
            $socialmedia = $aboutRepository->viewSocialMedia();
            $sessiondb = new Session($this->getDB());

            $sessionStart = $sessiondb->findLastsession();
            $startSession = $this->displayDateFrench($sessionStart->start_session);
        } else if ($switch === 2) {
            $userRepository = new User($this->getDB());
            $user = $userRepository->findUser($_SESSION['user']);
            if ($user === null) {
                $this->Redirection($this->generatepath("admin-login"));
            } else {
                $id_user = $user->id_user;

                if ($id_user != 4 || $id_user != 7) {
                    if (!$user->statut) {
                        $this->Redirection($this->generatepath("admin-login"));
                    }
                }

                $personName = $user->person_name;
                $role = $user->role;
                $id_role = $user->id_role;
                $username = $user->username;
                $id_user = $user->id_user;
                $id_person = $user->id_person;
                $userrC = new UserC($this->getDB(), $this->router, $this->url);
                $member = $userrC->checkperson($id_role, $id_person);
                if ($id_role === 'A') {
                    $pictureUser = $member->picture_admin;
                } else if ($id_role === 'M') {
                    $pictureUser = $member->picture_emp;
                } else {
                    $pictureUser = null;
                }

                $permission = $this->permissionAdmin($id_user, $this->url);

                if ($permission == false) {
                    //  echo 'pa gn acces';
                    $path = str_replace('.', DIRECTORY_SEPARATOR, 'admin.500');
                    require VIEWS . $path . '.php';
                    exit;
                } else if ($permission == 'admin') {
                    //  echo 'gn acces';
                    $can_cud = true;
                    $this->can_cud = true;
                } else {
                    $can_cud = $permission->can_cud;
                    $this->can_cud = $permission->can_cud;
                }
            }
        }



        $path = str_replace('.', DIRECTORY_SEPARATOR, $path);
        //  $params = array_merge($params,compact('about')); // Ajoutez routeManager aux paramètres
        require VIEWS . $path . '.php';
        // echo $this->url;
    }

    private function isAdmin(): int
    {
        $result = 0;
        $isAdminPart = str_starts_with($this->url, '/admin');

        if ($isAdminPart) {
            $isAuthenticated = isset($_SESSION['auth']) && $_SESSION['auth'] === "true";
            if (!$isAuthenticated) {
                session_destroy();
                $this->Redirection($this->generatepath("admin-login"));
            } else {
                // Gérer le cas où l'administrateur est authentifié
                if (isset($_SESSION['user'])) {
                    $userRepository = new User($this->getDB());
                    $user = $userRepository->findUser($_SESSION['user']);
                    if ($user !== null) {
                        if (isset($_SESSION['token']) && $_SESSION['token'] === $user->token) {
                            if ($user->statut) {
                                $result = 2;
                            } else {
                                session_destroy();
                                $this->Redirection($this->generatepath("admin-login"));
                            }
                        } else {
                        }
                    } else {
                        session_destroy();
                        $this->Redirection($this->generatepath("admin-login"));
                    }
                } else {
                    session_destroy();
                    $this->Redirection($this->generatepath("admin-login"));
                }
            }
        } else {
            $result = 1;
        }
        return $result;
    }

    public function permissionAdmin($id_user, $url)
    {
        if ($url == $this->generatepath('admin') || $url == $this->generatepath('admin-user') || $url == $this->generatepath('logout-user')) {
            return true;
        } else {
            if ($id_user == 4 || $id_user == 7) {
                return 'admin';
            } else {
                $cleanedUrl = $this->cleanUrl($url);

                $userRepository = new User($this->getDB());
                $result = $userRepository->findPermissionByURl($cleanedUrl, $id_user);
                if ($result != null) {
                    return $result;
                } else {
                    return false;
                }
            }
        }
    }

    private function cleanUrl($url)
    {
        $parsedUrl = parse_url($url);

        // Séparez le chemin en segments
        $pathSegments = explode('/', trim($parsedUrl['path'], '/'));

        // Ne conservez que les trois premiers segments
        $cleanedPath = implode('/', array_slice($pathSegments, 0, 3));

        // Ajoutez une barre oblique finale si le chemin a été divisé
        if (count($pathSegments) > 3) {
            $cleanedPath .= '/';
        }

        return '/' . $cleanedPath; // Ajoutez le slash initial
    }




    function generateMenus(
        $nav,
        $ul,
        $mainMenuTitle,
        $mainMenuActive,
        $mainIcon,
        $mainMenuLink = '#',
        array $menuItems = []
    ): string {
        $hasSubMenu = !empty($menuItems);

        $menuHTML = '';

        // Vérifiez si le menu principal doit être affiché
        $shouldDisplayMain = $hasSubMenu ? $this->checkSubMenuPermissions($menuItems) : $this->checkPermissions($mainMenuLink);

        // Vérifiez si le menu principal doit être affiché
        if ($shouldDisplayMain) {
            $menuOpen = $nav === $mainMenuActive ? 'menu-open' : '';
            $navlinkActive = $nav === $mainMenuActive ? 'active' : '';

            $menuIcon = $hasSubMenu ? '<i class="right fas fa-angle-left"></i>' : '';
            $isMenu = $hasSubMenu ? $menuOpen : '';

            $menuHTML .= '<li class="nav-item ' . $isMenu . '">';
            $menuHTML .= '<a href="' . $mainMenuLink . '" class="nav-link ' . $navlinkActive . '">';
            $menuHTML .= '<i class="' . $mainIcon . '"></i>';
            $menuHTML .= '<p>' . $mainMenuTitle . ' ' . $menuIcon . '</p>';
            $menuHTML .= ' </a>';

            if ($hasSubMenu) {
                $menuHTML .= '<ul class="nav nav-treeview">';

                foreach ($menuItems as $item) {
                    // Vérifiez la permission pour chaque élément du sous-menu
                    $permissionItem = $this->checkPermissions($item['link']);

                    // Affichez l'élément du sous-menu uniquement si l'utilisateur a la permission
                    if ($permissionItem) {
                        $menuHTML .= '<li class="nav-item">
                            <a href="' . $item['link'] . '" class="nav-link ' . ($ul === $item['ul'] ? 'active' : '') . '">
                              <i class="' . $item['icon'] . '"></i>
                              <p>' . $item['title'] . '</p>
                            </a>
                          </li>';
                    }
                }

                $menuHTML .= '</ul>';
            }

            $menuHTML .= '</li>' . PHP_EOL;
        }

        return $menuHTML;
    }

    // Fonction pour vérifier la permission des éléments du sous-menu
    function checkSubMenuPermissions($menuItems)
    {
        foreach ($menuItems as $item) {
            if ($this->checkPermissions($item['link'])) {
                return true; // Si au moins un élément a la permission, retourne vrai
            }
        }

        return false; // Aucun élément du sous-menu n'a la permission
    }



    public function checkPermissions($url)
    {
        $id_user = $_SESSION['user'];
        if ($url == $this->generatepath('admin') || $url == $this->generatepath('admin-user') || $url == $this->generatepath('logout-user')) {
            return true;
        } else {
            if ($id_user == 4 || $id_user == 7) {
                return true;
            } else {
                $userRepository = new User($this->getDB());
                $result = $userRepository->findPermissionByURl($url, $id_user);
                if ($result != null) {
                    return true;
                } else {
                    return false;
                }
            }
        }
    }

    /**
     * Redirige vers url voulu
     *
     * @param  mixed $url
     * @return void
     */
    protected function Redirection(string $url): void
    {
        header("Location:" . $url);
        exit;
    }


    /**
     * @throws Exception
     */
    public function generatepath(string $routeName, array $params = []): string
    {
        return $this->router->generate($routeName, $params);
    }

    /**
     * @throws Exception
     */
    public function getCreatedAt($date): string
    {
        return (new DateTime($date))->format('d/m/Y');
    }

    public function generateOptions($data, $valueProperty, $labelProperty, $selectedValue = ''): string
    {
        $options = '';

        $selectedValues = is_array($selectedValue) ? $selectedValue : [$selectedValue];

        foreach ($data as $item) {
            $value = $item->{$valueProperty} ?? '';
            $label = $item->{$labelProperty} ?? '';

            $isSelected = in_array($value, $selectedValues) ? 'selected' : '';

            $options .= '<option value="' . htmlspecialchars($value) . '" ' . $isSelected . '>' . htmlspecialchars($label) . '</option>' . PHP_EOL;
        }

        return $options;
    }

    function generateOptionsMultiple($data, $valueProperty, $labelProperty, $selectedValues = []): string
    {
        return $this->generateOptions($data, $valueProperty, $labelProperty, $selectedValues);
    }


    public  function generateOptionsFromConstantArray($array, $selectedValue = ''): string
    {
        $options = '';

        foreach ($array as $value) {
            $isSelected = $value === $selectedValue ? 'selected' : '';
            $options .= '<option value="' . htmlspecialchars($value) . '" ' . $isSelected . '>' . htmlspecialchars($value) . '</option>' . PHP_EOL;
        }

        return $options;
    }

    public function generateRadioFromConstantArray($array, $name, $selectedValue = ''): string
    {
        $radios = '';

        foreach ($array as $value) {
            $radios = $this->getStr($value, $selectedValue, $radios, $name, $value);
        }

        return $radios;
    }

    public function generateRadioFromDatabaseArray($data, $valueProperty, $labelProperty, $name, $selectedValue = ''): string
    {
        $radios = '';

        foreach ($data as $item) {
            $value = $item->{$valueProperty} ?? '';
            $label = $item->{$labelProperty} ?? '';
            $radios = $this->getStr($value, $selectedValue, $radios, $name, $label);
        }

        return $radios;
    }

    /**
     *
     * Genere un message json et un session si necessaire
     *
     * @param  mixed $result
     * @param  mixed $sucess
     * @param  mixed $error
     * @param  mixed $sessionSucess
     * @param  mixed $sessionError
     * @return void
     */
    protected function messageCUD(bool $result, string $sucess, string $error, bool $sessionSucess = true, bool $sessionError = false): void
    {
        if ($result) {
            if ($sessionSucess) {
                $_SESSION['succes'] = $sucess;
            }
            echo json_encode(['code' => 0, 'msg' => $sucess]);
        } else {
            if ($sessionError) {
                $_SESSION['error'] = $error;
            }
            echo json_encode(['code' => 404, 'msg' => $error]);
        }
    }


    protected function getDB(): DatabaseConnection
    {
        return $this->db;
    }

    public function lastInsertId(): bool| string
    {
        return $this->db->getConnection()->lastInsertId();
    }

    public function displayDateFrench($dateString): string
    {
        $date = DateTime::createFromFormat('Y-m-d', $dateString);

        $moisEnFrancais = [
            '01' => 'janvier',
            '02' => 'février',
            '03' => 'mars',
            '04' => 'avril',
            '05' => 'mai',
            '06' => 'juin',
            '07' => 'juillet',
            '08' => 'août',
            '09' => 'septembre',
            '10' => 'octobre',
            '11' => 'novembre',
            '12' => 'décembre',
        ];
        return $date->format('d ') . $moisEnFrancais[$date->format('m')] . $date->format(' Y');
    }

    public function getGetLinks()
    {
        $allRoutes = $this->router->getRoutes();
        $donneesFiltrees = array();

        // Parcourir le tableau initial
        foreach ($allRoutes as $entree) {
            // Vérifier si la méthode HTTP est "GET"
            if ($entree[0] === "GET") {
                // Ajouter l'entrée à votre tableau filtré
                $donneesFiltrees[] = $entree;
            }
        }
        return $donneesFiltrees;
    }
}
