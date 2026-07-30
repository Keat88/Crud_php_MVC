<?php
function ModelDelete()
{
?> <!-- Modal -->
    <div class="modal fade" id="ModalDelete" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form  method="POST">

                    <input type="text" name="delete_id"  class="form-control" value="" id="id_delete" />
                    <div class=" modal-body">
                        <h2>

                            Do you want to delete ?
                        </h2>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>


                        <button type="submit" name="Yes_delete" class="btn btn-danger">Yes</button>

                    </div>
                </form>
            </div>
        </div>
    </div>
<?php } ?>