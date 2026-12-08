
<div id="modalmantenimiento" class="modal fade" data-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content bd-0">

            <div class="modal-header pd-y-20 pd-x-25">
                <h6 id="modalTitulo" class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">
                    Nuevo Producto
                </h6>
            </div>

            <form id="formProducto" method="post">
                <div class="modal-body pd-25">

                    <input type="hidden" id="prod_id" name="prod_id">

                    <div class="form-group d-flex align-items-center">
                        <label class="form-control-label me-2" for="prod_nom">
                            Nombre del Producto:
                        </label>

                        <input
                            type="text"
                            class="form-control me-2"
                            name="prod_nom"
                            id="prod_nom"
                            maxlength="150"
                            placeholder="Ingrese el nombre del producto"
                            required
                        >
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" id="btnGuardar"
                        class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">
                        Guardar
                    </button>

                    <button type="button"
                        class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium"
                        data-dismiss="modal">
                        Cancelar
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
