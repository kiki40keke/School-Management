<?php


/*
function generateMenus($nav, $ul, $mainMenuLink='#', $mainMenuTitle,$mainMenuActive,$mainIcon, $menuItems = array()){
    $hasSubMenu = !empty($menuItems);

    $menuOpen=$nav===$mainMenuActive ? 'menu-open': '';
    $navlinkActive=$nav===$mainMenuActive ? 'active': '';
     
    $menuIcon=$hasSubMenu ?'<i class="right fas fa-angle-left"></i>': '';
    $isMenu=$hasSubMenu ? $menuOpen :'';

    $menuHTML='<li class="nav-item '.$isMenu.'">';
    $menuHTML.='<a href="'.$mainMenuLink.'" class="nav-link '.$navlinkActive.'">';
    $menuHTML.='<i class="'.$mainIcon.'"></i>';
    $menuHTML.='<p>'.$mainMenuTitle.' '.$menuIcon.'</p>';
    $menuHTML.=' </a>';

    if ($hasSubMenu) {
        $menuHTML.= '<ul class="nav nav-treeview">';

        foreach ($menuItems as $item) {
            $menuHTML.= '<li class="nav-item">
                <a href="'.$item['link'] . '" class="nav-link ' . ($ul === $item['ul'] ? 'active' : '') . '">
                  <i class="' . $item['icon'] . '"></i>
                  <p>' . $item['title'] . '</p>
                </a>
              </li>';
        }

        $menuHTML.= '</ul>';

    }
        
    $menuHTML.='</li>'. PHP_EOL;

    return $menuHTML;

}
*/





?>






<?php

define('MENUS', array(
    array(
        'mainMenuLink' => $this->generatepath('admin'),
        'mainMenuTitle' => 'Tableau de bord',
        'mainMenuActive' => 'home',
        'mainIcon' => 'nav-icon fas fa-th'
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Nos Programmes',
        'mainMenuActive' => 'programme',
        'mainIcon' => 'nav-icon fas fa-chalkboard',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-variation'), 'title' => 'Variations', 'ul' => 'variation', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-program'), 'title' => 'Programmes', 'ul' => 'programme', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-program-fee'), 'title' => 'Frais programme', 'ul' => 'fee-program', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-course'), 'title' => 'Cours', 'ul' => 'course', 'icon' => 'far fa-circle nav-icon'),
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'A Propos',
        'mainMenuActive' => 'about',
        'mainIcon' => 'nav-icon fas fa-tachometer-alt',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-about'), 'title' => 'Profil & Contact', 'ul' => 'about', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-testimonial'), 'title' => 'Témoignage', 'ul' => 'testiomial', 'icon' => 'far fa-circle nav-icon'),
            array('link' =>  $this->generatepath('admin-team'), 'title' => 'Liste administrateur', 'ul' => 'team', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-team-form'), 'title' => 'Ajouter administrateur', 'ul' => 'form-team', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-galery'), 'title' => 'Gallerie', 'ul' => 'gallery', 'icon' => 'far fa-circle nav-icon'),
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Session Academiques',
        'mainMenuActive' => 'academic',
        'mainIcon' => 'nav-icon fas fa-tachometer-alt',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-classroom'), 'title' => 'Salle', 'ul' => 'classroom', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-session'), 'title' => 'Session', 'ul' => 'session', 'icon' => 'far fa-circle nav-icon'),
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Gestion Professeur',
        'mainMenuActive' => 'teacher',
        'mainIcon' => 'nav-icon fas fa-tachometer-alt',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-teacher'), 'title' => 'Liste des professeurs', 'ul' => 'teacher', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-teacher-form'), 'title' => 'Ajouter Professeur', 'ul' => 'form-teacher', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-assignement'), 'title' => 'Gestion horaire et affiliation', 'ul' => 'assignement', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-schedule'), 'title' => 'Liste horaires', 'ul' => 'schedule', 'icon' => 'far fa-circle nav-icon'),
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Gestion Employer',
        'mainMenuActive' => 'employee',
        'mainIcon' => 'nav-icon fas fa-tachometer-alt',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-employee'), 'title' => 'Liste des employés', 'ul' => 'employee', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-employee-form'), 'title' => 'Ajouter employés', 'ul' => 'form-employee', 'icon' => 'far fa-circle nav-icon')
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Gestion Etudiant',
        'mainMenuActive' => 'student',
        'mainIcon' => 'nav-icon fas fa-tachometer-alt',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-student'), 'title' => 'Liste Etudiants', 'ul' => 'student', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-student-form'), 'title' => 'Ajouter étudiant', 'ul' => 'student-form', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-student-affiliation'), 'title' => 'Liste Affiliations', 'ul' => 'affiliation', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-student-affiliation-form'), 'title' => 'Ajouter affiliation', 'ul' => 'student-form-affiliation', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-student-admission'), 'title' => "Demande d'admission", 'ul' => 'admission', 'icon' => 'far fa-circle nav-icon'),
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Gestion des notes',
        'mainMenuActive' => 'skill',
        'mainIcon' => 'nav-icon fas fa-tachometer-alt',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-awards'), 'title' => 'Palmarès', 'ul' => 'award', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-evaluation'), 'title' => 'Evaluation', 'ul' => 'evaluation', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-rating'), 'title' => 'Notes', 'ul' => 'rating', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-report-single'), 'title' => 'Bulletin individuel', 'ul' => 'report-individual', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-report-group'), 'title' => 'Bulletin par groupe', 'ul' => 'group-individual', 'icon' => 'far fa-circle nav-icon'),
        )
    ),

    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Gestion des utlisateurs',
        'mainMenuActive' => 'user',
        'mainIcon' => 'nav-icon fas fa-tachometer-alt',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-all-user'), 'title' => 'Liste Utilisateur', 'ul' => 'all-user', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('admin-register'), 'title' => 'Pre-Utlisateur', 'ul' => 'preuser', 'icon' => 'far fa-circle nav-icon'),
            array('link' => $this->generatepath('logout-user'), 'title' => 'Deconnecter', 'ul' => 'none', 'icon' => 'far fa-circle nav-icon'),
        )
    ),
));

?>


<?php
           
          