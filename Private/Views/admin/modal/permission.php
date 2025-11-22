
<?php

define('AllURL', array(
    array(
        'mainMenuLink' => '',
        'mainMenuTitle' => 'Selectionner une page',
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Nos Programmes',
        
        'menuItems' => array(
            array('link' => $this->generatepath('admin-variation'), 'title' => 'Liste Variations'),
            array('link' => $this->generatepath('admin-program'), 'title' => 'Liste Programmes'),
            array('link' => $this->generatepath('admin-program-single'), 'title' => 'un programme'),
            array('link' => $this->generatepath('admin-program-fee'), 'title' => 'Frais programme' ),
            array('link' => $this->generatepath('admin-course'), 'title' => 'Cours',),
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'A Propos',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-about'), 'title' => 'Profil & Contact'),
            array('link' => $this->generatepath('admin-testimonial'), 'title' => 'Témoignage'),
            array('link' =>  $this->generatepath('admin-team'), 'title' => 'Liste administrateur'),
            array('link' =>  $this->generatepath('admin-team-single'), 'title' => 'Un administrateur'),
            array('link' => $this->generatepath('admin-team-form'), 'title' => 'Ajouter administrateur',),
            array('link' => $this->generatepath('admin-galery'), 'title' => 'Gallerie'),
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Session Academiques',
      
        'menuItems' => array(
            array('link' => $this->generatepath('admin-classroom'), 'title' => 'Liste salle'),
            array('link' => $this->generatepath('admin-session'), 'title' => 'Liste session'),
            array('link' => $this->generatepath('admin-session-single'), 'title' => 'Une session'),
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Gestion Professeur',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-teacher'), 'title' => 'Liste des professeurs'),
            array('link' => $this->generatepath('admin-teacher-single'), 'title' => 'un professeur'),
            array('link' => $this->generatepath('admin-teacher-form'), 'title' => 'Ajouter Professeur'),
            array('link' => $this->generatepath('admin-assignement'), 'title' => 'Gestion horaire et affiliation'),
            array('link' => $this->generatepath('admin-schedule'), 'title' => 'Liste horaires'),
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Gestion Employer',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-employee'), 'title' => 'Liste des employés'),
            array('link' => $this->generatepath('admin-employee-single'), 'title' => 'Un employé'),
            array('link' => $this->generatepath('admin-employee-form'), 'title' => 'Ajouter employés')
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Gestion Etudiant',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-student'), 'title' => 'Liste Etudiants'),
            array('link' => $this->generatepath('admin-student-single'), 'title' => 'un etudiants'),
            array('link' => $this->generatepath('admin-student-form'), 'title' => 'Ajouter étudiant'),
            array('link' => $this->generatepath('admin-student-affiliation'), 'title' => 'Liste Affiliations'),
            array('link' => $this->generatepath('admin-student-affiliation-form'), 'title' => 'Ajouter affiliation'),
            array('link' => $this->generatepath('admin-student-admission'), 'title' => "Demande d'admission"),
        )
    ),
    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Gestion des notes',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-awards'), 'title' => 'Liste Palmarès'),
            array('link' => $this->generatepath('admin-award-single'), 'title' => 'details Palmarès'),
            array('link' => $this->generatepath('admin-evaluation'), 'title' => 'Liste evaluation'),
            array('link' => $this->generatepath('admin-evaluation-single'), 'title' => 'un evaluation'),
            array('link' => $this->generatepath('admin-rating'), 'title' => 'Notes'),
            array('link' => $this->generatepath('admin-report-single'), 'title' => 'Bulletin individuel'),
            array('link' => $this->generatepath('admin-report-group'), 'title' => 'Bulletin par groupe'),
        )
    ),

    array(
        'mainMenuLink' => '#',
        'mainMenuTitle' => 'Gestion des utlisateurs',
        'menuItems' => array(
            array('link' => $this->generatepath('admin-register'), 'title' => 'Pre-Utlisateur'),
        )
    ),
));

function getTitleForLink($searchLink) {
    foreach (AllURL as $menu) {
        if (isset($menu['menuItems']) && is_array($menu['menuItems']) && count($menu['menuItems']) > 0) {
            // Search within menuItems
            foreach ($menu['menuItems'] as $menuItem) {
                if ($menuItem['link'] == $searchLink) {
                    return $menuItem['title'];
                }
            }
        } else {
            // Search within mainMenuLink
            if ($menu['mainMenuLink'] == $searchLink) {
                return $menu['mainMenuTitle'];
            }
        }
    }

    // Return null if link is not found
    return null;
}

?>

<?php

function generateDropdown($menus) {
    $html = '<select class="form-control select2" id="page_name" name="page_name" style="width: 100%;">';

    foreach ($menus as $menu) {
        if (isset($menu['menuItems']) && is_array($menu['menuItems']) && count($menu['menuItems']) > 0) {
            // Dropdown with optgroup
            $html .= '<optgroup label="' . $menu['mainMenuTitle'] . '">';

            foreach ($menu['menuItems'] as $menuItem) {
                $html .= '<option value="' . $menuItem['link'] . '">' . $menuItem['title'] . '</option>';
            }

            $html .= '</optgroup>';
        } else {
            // Dropdown without optgroup
            $html .= '<option value="' . $menu['mainMenuLink'] . '">' . $menu['mainMenuTitle'] . '</option>';
        }
    }

    $html .= '</select>';
    
    return $html;
}



?>


<div class="modal fade" id="modal_add_permission" data-bs-backdrop="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Ajouter un acces a une page</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form_add_permission">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="page_name">Liste des pages:</label>
                        <?php
                           echo generateDropdown(AllURL);
                        ?>
                    </div>
                    <div class="form-group">
                        <label for="">Acces:</label>
                        <div class="form-check">
                          <input class="form-check-input" id="can_cud" name="can_cud" type="checkbox">
                          <label class="form-check-label" for="can_cud">Peut(ajouter, modifier, supprimer)</label>
                        </div>
                     
                      </div>
                    <div class="form-group">
                        <div class="progress d-none">
                            <div class="progress-bar" style="width:0%">0%</div>
                        </div>
                    </div>
                </div>


                <div class="modal-footer justify-content-between">
                    <input type="hidden" name="id_user" id="user_id" value="<?= $users->id_user?>">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                        Inserer
                    </button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_edit_permission" data-bs-backdrop="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">modifier les action sur cette page</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form_edit_permission">
                <div class="modal-body">
                    
                    <div class="form-group">
                        <label for="">Acces:</label>
                        <div class="form-check">
                          <input class="form-check-input" id="v_update" name="can_cud" type="checkbox">
                          <label class="form-check-label" for="v_update">Peut(ajouter, modifier, supprimer)</label>
                        </div>
                     
                        
                      </div>
                    <div class="form-group">
                        <div class="progress d-none">
                            <div class="progress-bar" style="width:0%">0%</div>
                        </div>
                    </div>
                </div>


                <div class="modal-footer justify-content-between">
                    <input type="hidden" name="id_user" value="<?= $users->id_user?>">
                    <input type="hidden" name="id_permission" id="id_permission">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                        modifier
                    </button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>