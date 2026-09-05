
                <div class="col-sm-6 text-center" >
                    <div class="col-sm-12">
                        <img src="resources/assets/icons/logoGP.png" alt="Grupo Perusis S.A.C." class="icon-size">
                    </div>
                    <div class="col-sm-12">
                        <h5 for=""> <strong> Grupo Perusis S.A.C.</strong></h5>
                        <h5 for="">Jr.Moquegua Nro. 190 PUNO - PUNO - PUNO	</h5>
                    </div>
                </div>
                <div class="col-sm-6 text-center">
                    <h1 class="tittle"> <strong>REPORTE DEL DÍA</strong></h1>
                    <h4 class="">ÓRDENES DE COMPRA</h4>
                    <h3 class="">N° GP-00001</label><br>
                    <button class="btn btn-danger btn-raised">Generar Reporte</button>
    
                </div>    
    
            </div>
            <div class="container-fluid">
                <div class="panel panel-danger">
                    <div class="panel-heading">
                        <h3 class="panel-title text-light">
                            <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; <strong>LISTA DE ORDENES POR FASE  </strong> 
                        </h3>
                    </div>
                    <div class="panel-body">
                        <table >
                            <tr>
                                <th>Empresa:</th>
                                <td>&nbsp;Grupo Perusis S.A.C.</td>
                            </tr>
                            <tr>
                                <th>Usuario:</th>
                                <td>&nbsp;<?php echo htmlspecialchars($_SESSION['usuario']) ?></td>
                            </tr>
                            <tr>
                                <th>Fecha y Hora:</th>
                                <td>&nbsp;<?php echo date(' d F Y h:i A');?></td>
                            </tr>
                        </table>
                        <br>
                        <!-- Fase de compromiso-->
                        <div class="container-fluid">
                            <div class="panel panel-secondary">
                                <div class="panel-heading">
                                    <h3 class="panel-title text-danger">
                                        <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; FASE: COMPROMISO
                                    </h3>
                                </div>
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover text-center" id="rpcompromiso" >
                                            <thead>
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th class="text-center">N° OC</th>
                                                    <th class="text-center">ENTIDAD CONTRATANTE</th>
                                                    <th class="text-center">MONTO</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php echo $_SESSION['COMPROMISO_GRUPO PERUSIS S.A.C'];?>
                                            </tbody>
                                        </table>
                                        <div class="text-right">Total Fase Compromiso: S/ <?php echo $_SESSION['COMPROMISOGRUPO PERUSIS S.A.Ct'];?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Fase de devengado-->
                        <div class="container-fluid">
                            <div class="panel panel-secondary">
                                <div class="panel-heading">
                                    <h3 class="panel-title text-danger">
                                        <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; FASE: DEVENGADO
                                    </h3>
                                </div>
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover text-center" id="rpdevengado">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th class="text-center">N° OC</th>
                                                    <th class="text-center">ENTIDAD CONTRATANTE</th>
                                                    <th class="text-center">MONTO</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php echo $_SESSION['DEVENGADO_GRUPO PERUSIS S.A.C'];;?>
                                            </tbody>
                                        </table>
                                        <div class="text-right" >Total Fase Devengado: S/ <?php echo $_SESSION['DEVENGADOGRUPO PERUSIS S.A.Ct'];?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Fase de girado-->
                        <div class="container-fluid">
                            <div class="panel panel-secondary">
                                <div class="panel-heading">
                                    <h3 class="panel-title text-danger">
                                        <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; FASE: GIRADO
                                    </h3>
                                </div>
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover text-center" id="rpgirado">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th class="text-center">N° OC</th>
                                                    <th class="text-center">ENTIDAD CONTRATANTE</th>
                                                    <th class="text-center">MONTO</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php echo $_SESSION['GIRADO_GRUPO PERUSIS S.A.C'];?>
                                            </tbody>
                                        </table>
                                        <div class="text-right">Total Fase Girado: S/ <?php echo $_SESSION['GIRADOGRUPO PERUSIS S.A.Ct'];?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right"><strong>Total: S/ <?php echo $_SESSION['total_GRUPO PERUSIS S.A.C'];?></strong></div>
                    </div>
                </div>
            </div>
    
        </section>