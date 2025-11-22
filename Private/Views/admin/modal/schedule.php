<div class="modal fade" id="modal_add_affiliation" data-bs-backdrop="false">
        <div class="modal-dialog modal-lg">
            <form id="form_add_affiliation">
                <div class="modal-content">
                    <div class="modal-header">
                    <h4 class="modal-title">Affilier un cours a un professeur</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    
                    <div class="modal-body">

                        <div class="row">
                            <div class="form-group col-md-5">
                                <label>Session</label>
                                <select class="form-control" id="id_session_promo" name="id_session_promo" onchange="resetMenus()">
                                    <option  selected value="">Sélectionner</option>
                                            <?php foreach($allsession as $session): ?> 
                                            <option value="<?= $session->id_session_promo ?>"><?= $session->start_session ?></option>
                                            <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Vacation</label>
                                <select class="form-control" id="id_vacation" name="id_vacation" onChange="getGroupSession(this.value);">
                                    <option  value="">-- Sélectionner  --</option>
                                    <?php foreach($allvacation as $vacation): ?> 
                                              <option value="<?= $vacation->id_vacation ?>"><?= $vacation->name_vaction ?></option>
                                              <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label>Groupe</label>
                                <select class="form-control" id="id_group_session" name="id_group_session">
                                <option  value="">Sélectionner</option>

                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Programme</label>
                                <select class="form-control select2" id="id_program" name="id_program" onChange="getCourse(this.value);" style="width: 100%;">
                                    <option  value="">-- Sélectionner --</option>
                                    
                                    <?php foreach($allprogram as $program): ?> 
                                                    <option value="<?= $program->id_program ?>"><?= $program->name_program ?></option>
                                     <?php endforeach; ?>
                                     
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Cours</label>
                                <select class="form-control select2" id="id_course_program" name="id_course_program" style="width: 100%;">
                                <option  value="">-- Sélectionner --</option>

                                </select>
                            </div>
                        </div>

                        

                        <div class="row">
                            <div class="form-group col-md-12">
                                <label>Professeur</label>
                                <select class="form-control select2" id="id_teacher" name="id_teacher" style="width: 100%;">
                                <option value="">-- Sélectionner  --</option>
                                <?php if(isset($allteacher)) :?>
                                <?php foreach($allteacher as $teacher): ?> 
                                        <option value="<?= $teacher->id_teacher ?>"><?= $teacher->last_name_person ?> <?= $teacher->first_name_person ?></option>
                                <?php endforeach; ?>
                                <?php endif; ?>
                                </select>
                            </div>
                        </div>
                       
                        <div class="form-group">
                                <div class="progress d-none">
                                <div class="progress-bar" style="width:0%">0%</div>
                                </div>
                        </div>
                    
                    </div>


                    <div class="modal-footer justify-content-between">
                        <input type="hidden" name="add_affiliation" value="5">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Affilier
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </form>
            
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_add_affiliation_single" data-bs-backdrop="false">
        <div class="modal-dialog modal-lg">
            <form id="form_add_affiliation_single">
                <div class="modal-content">
                    <div class="modal-header">
                    <h4 class="modal-title">Affilier un cours a un professeur</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    
                    <div class="modal-body">

                        <div class="row">
                            <div class="form-group col-md-5">
                                <label>Session</label>
                                <select class="form-control" id="id_session_promos" name="id_session_promo" onchange="resetMenuss()">
                                    <option  selected value="">Sélectionner</option>
                                            <?php foreach($allsession as $session): ?> 
                                            <option value="<?= $session->id_session_promo ?>"><?= $session->start_session ?></option>
                                            <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Vacation</label>
                                <select class="form-control" id="id_vacations" name="id_vacation" onChange="getGroupSessions(this.value);">
                                    <option  value="">-- Sélectionner  --</option>
                                    <?php foreach($allvacation as $vacation): ?> 
                                              <option value="<?= $vacation->id_vacation ?>"><?= $vacation->name_vaction ?></option>
                                              <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label>Groupe</label>
                                <select class="form-control" id="id_group_sessions" name="id_group_session">
                                <option  value="">Sélectionner</option>

                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Programme</label>
                                <select class="form-control select2" id="id_programs" name="id_program" onChange="getCourses(this.value);" style="width: 100%;">
                                    <option  value="">-- Sélectionner --</option>
                                    <?php foreach($allprogram as $program): ?> 
                                                    <option value="<?= $program->id_program ?>"><?= $program->name_program ?></option>
                                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Cours</label>
                                <select class="form-control select2" id="id_course_programs" name="id_course_program" style="width: 100%;">
                                <option  value="">-- Sélectionner --</option>

                                </select>
                            </div>
                        </div>

                       
                        <div class="form-group">
                                <div class="progress d-none">
                                <div class="progress-bar" style="width:0%">0%</div>
                                </div>
                        </div>
                    
                    </div>


                    <div class="modal-footer justify-content-between">
                        <input type="hidden" name="add_affiliation" value="5">
                        <input type="hidden" name="id_teacher"  value="<?= $teacher->id_teacher ?>">

                        <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Affilier
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </form>
            
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_add_schedule" data-bs-backdrop="false">
        <div class="modal-dialog">
            <form id="form_add_schedule"">
                <div class="modal-content">
                    <div class="modal-header">
                    <h4 class="modal-title">Affilier un cours a un professeur</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    
                    <div class="modal-body">

                        
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Salle de classe</label>
                                <select class="form-control select2" id="id_classroom" name="id_classroom"  style="width: 100%;">
                                    <option selected value="">-- Sélectionner --</option>
                                    <?php foreach($allClassroom as $classroom): ?> 
                                                    <option value="<?= $classroom->id_classroom ?>"><?= $classroom->name_classroom ?></option>
                                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Jour</label>
                                <select class="form-control select2" id="day_of_week" name="day_of_week" style="width: 100%;">
                                <option selected value="">-- Sélectionner --</option>
                                <option value="Lundi">Lundi</option>
                                <option value="Mardi">Mardi</option>
                                <option value="Mercredi">Mercredi</option>
                                <option value="Jeudi">Jeudi</option>
                                <option value="Vendredi">Vendredi</option>
                                <option value="Samedi">Samedi</option>
                                <option value="Dimanche">Dimanche</option>

                                </select>
                            </div>
                        </div>

                        

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="start_time">Heure de début</label>
                                <input type="time" class="form-control" id="start_time" name="start_time" min="07:00" max="20:00">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="end_time">Heure de fin</label>
                                <input type="time" class="form-control" id="end_time"  name="end_time" min="07:00" max="20:00">
                            </div>
                        </div>

                        
                       
                        <div class="form-group">
                                <div class="progress d-none">
                                <div class="progress-bar" style="width:0%">0%</div>
                                </div>
                        </div>

                        <p>
                            Si l'enseignant dispose déjà d'un emploi du temps pour le même cours avec un autre groupe d'étudiants, le choix du même jour et du même intervalle de temps sera considéré comme un tronc commun.
                        </p>

                        <p>
                            <ul id="viewerrors"  class="bg-danger d-none">
                                
                            </ul>
                        </p>
                    </div>


                    <div class="modal-footer justify-content-between">
                        <input type="hidden" name="add_schedule" value="5">
                        <input type="hidden"   id="id_affiliate" name="id_affiliate" value="0">

                        <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                            Ajouter
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </form>
            
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_view_schedule" data-bs-backdrop="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                <h4 class="modal-title">Liste horaires avec cet affiliation </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                
                <div class="modal-body">
                    <table id="table_schedule" class="table table-bordered table-hover table-responsive">
                        <thead>
                            <th>Classe</th>
                            <th>Jours</th>
                            <th>Heure de début</th>
                            <th>Heure de fin</th>
                        </thead>
                        <tbody id="body_shedule">
                            
                        </tbody>
                    </table>
                </div>


                <div class="modal-footer justify-content-between">
                   

                    <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                    
                </div>
            </div>
            <!-- /.modal-content -->
            
        </div>
        <!-- /.modal-dialog -->
</div>