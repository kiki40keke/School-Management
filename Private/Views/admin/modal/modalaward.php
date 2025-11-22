<div class="modal fade" id="modal_add_award" data-bs-backdrop="false">
        <div class="modal-dialog modal-lg">
            <form id="form_add_award">
                <div class="modal-content">
                    <div class="modal-header">
                    <h4 class="modal-title">Ajouter une palmares</h4>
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

                        
                       
                        <div class="form-group">
                                <div class="progress d-none">
                                <div class="progress-bar" style="width:0%">0%</div>
                                </div>
                        </div>
                    
                    </div>


                    <div class="modal-footer justify-content-between">
                        <input type="hidden" name="add_award" value="5">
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