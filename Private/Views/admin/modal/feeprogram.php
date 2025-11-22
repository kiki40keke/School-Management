<div class="modal fade" id="modal_insert_fee_program">
        <div class="modal-dialog  modal-xl">
            <form id="form_insert_fee_program">
                <div class="modal-content">
                    <div class="modal-header">
                    <h4 class="modal-title">Insertion frais de programme</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                
                                <label>Session academique</label>
                                <select class="form-control select2" style="width: 100%;" id="id_session_promo"  name="id_session_promo">
                                <option selected value="">Choisir une session</option>
                                <?php foreach($allsession as $session): ?> 
                                <option value="<?= $session->id_session_promo ?>"><?= $session->start_session ?></option>
                                <?php endforeach; ?>
                                </select>
                            </div>
                            <div class=" form-group col-md-6">
                            
                                <label>Programme</label>
                                <select class="form-control select2" style="width: 100%;" id="id_program" name="id_program">
                                <option selected value="">Choisir une programme</option>
                                <?php foreach($allprogram as $program): ?> 
                                <option value="<?= $program->id_program ?>"> <?= $program->name_program ?> </option>
                                <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                            
                                <label for="registration_fee">Frais d'inscription</label>
                                <input type="number" class="form-control" id="registration_fee" name="registration_fee" >
                                
                            </div>

                            <div class="form-group col-md-6">
                            
                                <label for="entrance_fee">Frais d'entrée</label>
                                <input type="number" class="form-control" id="entrance_fee" name="entrance_fee">
                                
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                
                                <label>Type de versement</label>
                                <select class="form-control"  id="enabled_month_fee"  name="enabled_month_fee">
                                    <option selected value="">Choisir une type</option>
                                    <option value="oui">Versement mensuel</option>
                                    <option value="non">Versement par session</option>
                                </select>
                            
                            </div>

                            <div class="form-group col-md-4">
                                <label for="session_or_month_fee">Versement</label>
                                <input type="number" class="form-control" id="session_or_month_fee" name="session_or_month_fee" >
                            </div>

                            <div class="form-group col-md-4">
                                <label for="total_fee_program">Frais Total</label>
                                <input type="number" class="form-control" id="total_fee_program" name="total_fee_program" >
                            </div>

                        </div>

                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="details_fee_program" class="form-label">Details </label>

                                <textarea class="form-control summernote" name="details_fee_program" id="details_fee_program"  rows="4" cols="150"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="progress d-none">
                                <div class="progress-bar" style="width:0%">0%</div>
                            </div>
                        </div>
                            
                    </div>
                    <div class="modal-footer justify-content-between">
                            <input type="hidden" name="insert_fee_program" value="5">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                            <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Inserer
                            </button>
                    </div>
                    
                </div>
                <!-- /.modal-content -->
            </form>
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_update_fee_program">
        <div class="modal-dialog  modal-xl">
            <form id="form_update_fee_program">
                <div class="modal-content">
                    <div class="modal-header">
                    <h4 class="modal-title" id="namefee"></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    <div class="modal-body" id="formfee">
                        
                    </div>
                    <div class="modal-footer justify-content-between">
                            <input type="hidden" name="update_fee_program" value="5">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                            <button type="reset" class="btn btn-secondary">Réinitialiser</button>
                            <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Modifier
                            </button>
                    </div>
                    
                </div>
                <!-- /.modal-content -->
            </form>
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_view_price_program">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title" id="title_testi"></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p id="descript_testi"></p>
            </div>
            <div class="modal-footer justify-content-between">
                <button  class="btn btn-default" data-dismiss="modal">Fermer</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>