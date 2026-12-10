<!-- Modal para registrar y editar productos -->
<div id="modalmantenimiento" class="modal fade" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content bd-0">

            <div class="modal-header pd-y-20 pd-x-25">
                <h6 id="mdltitulo" class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Nuevo Registro</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="producto_form" method="post" autocomplete="off" novalidate>
                <div class="modal-body pd-25">

                    <div id="alertaModal" class="alert alert-danger d-none" role="alert"></div>

                    <input type="hidden" name="prod_id" id="prod_id">

                    <div class="form-group mg-b-0">
                        <label class="form-control-label" for="prod_nom">Nombre del Producto: <span class="tx-danger">*</span></label>
                        <input type="text" class="form-control" name="prod_nom" id="prod_nom" placeholder="Ingrese el nombre del producto" maxlength="150">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" id="btnGuardar" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">Guardar</button>
                    <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-dismiss="modal">Cerrar</button>
                </div>
            </form>

        </div>
    </div><!-- modal-dialog -->
</div><!-- modal -->

<!-- Modal de confirmación antes de eliminar -->
<div id="modalconfirmar" class="modal fade" data-backdrop="static">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0">

            <div class="modal-header pd-y-20 pd-x-25">
                <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Confirmar eliminación</h6>
            </div>

            <div class="modal-body pd-25">
                <p class="mg-b-0">¿Está seguro de que desea eliminar este producto? Dejará de aparecer en el listado.</p>
            </div>

            <div class="modal-footer">
                <button type="button" id="btnConfirmarEliminar" class="btn btn-danger tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">Sí, eliminar</button>
                <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-dismiss="modal">Cancelar</button>
            </div>

        </div>
    </div><!-- modal-dialog -->
</div><!-- modal -->
