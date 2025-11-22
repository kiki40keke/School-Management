<div class="modal fade" id="modal_add_rating" data-bs-backdrop="false">
        <div class="modal-dialog modal-sm">
            <form id="form_add_rating">
                <div class="modal-content">
                    <div class="modal-header">
                    <h4 class="modal-title">ajouter ou modifier une note</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    
                    <div class="modal-body">

                        
                        
                        <div class="row">
                            
                            <div class="form-group col-md-12">
                                    <label for="value_rating">Notes:</label>
                                    <input type="number" class="form-control" name="value_rating" id="value_rating">
                            </div>
                        </div>

                        <p>
                            <ul id="viewerrorsrating"  class="bg-danger d-none">
                                
                            </ul>
                        </p>

                        
                       
                        <div class="form-group">
                                <div class="progress d-none">
                                <div class="progress-bar" style="width:0%">0%</div>
                                </div>
                        </div>
                    
                    </div>
                    

                    <div class="modal-footer justify-content-between">
                        <input type="hidden" name="add_rating" value="5">
                        <input type="hidden" name="id_student" id="id_student">
                        <input type="hidden" name="id_evaluation" id="id_evaluation" value="<?= $evaluation->id_evaluation?? ''?>">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                            ajuster
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </form>
            
        </div>
        <!-- /.modal-dialog -->
</div>