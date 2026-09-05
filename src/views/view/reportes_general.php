
                <div class="col-sm-2 text-center" >
                    <div class="col-sm-12">
                        <img src="resources/assets/icons/logoGP.png" alt="Grupo Perusis S.A.C." class="icon-size">
                    </div>
                    <div class="col-sm-12">
                        <h5 for="">Jr.Moquegua Nro. 190 PUNO - PUNO - PUNO	</h5>
                    </div>
                </div>
                <div class="col-sm-2 text-center" >
                    <div class="col-sm-12">
                        <img src="resources/assets/icons/logoMp.png" alt="Mi panel S.A.C." class="icon-size">
                    </div>
                    <div class="col-sm-12">
                        <h5 for="">Jr.Moquegua Nro. 190 PUNO - PUNO - PUNO	</h5>
                    </div>
                </div>
                <div class="col-sm-2 text-center" >
                    <div class="col-sm-12">
                        <img src="resources/assets/icons/logoOs.png" alt="Open Store S.A.C." class="icon-size">
                    </div>
                    <div class="col-sm-12">
                        <h5 for="">Jr.Moquegua Nro. 190 PUNO - PUNO - PUNO	</h5>
                    </div>
                </div>
                <div class="col-sm-6 text-center">
                    <h1 class="tittle"> <strong>REPORTE DEL DÍA</strong></h1>
                    <h4 class="">ÓRDENES DE COMPRA</h4>
                    <h3 class="">N° GP-00001</label><br>
                    <a href="../src/controller/generar_pdf.php" target="_blank" rel="noopener noreferrer"><button  class="btn btn-danger btn-raised">Generar Reporte</button></a>
                    
    
                </div>    
    
            </div>
            <div class="container-fluid">
                <div class="panel">
                    <div class="panel-heading">
                        <h3 class="panel-title text-dark">
                            <i class="zmdi zmdi-format-list-bulleted"></i> &nbsp; <strong>LISTA DE ORDENES POR FASE  </strong> 
                        </h3>
                    </div>
                    <div class="panel-body">
                        <table >
                            <tr>
                                <th>Empresa:</th>
                                <td>&nbsp;Grupo Perusis S.A.C. / Open Store S.A.C / Mi Panel S.A.C. </td>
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
                            <div class="panel">
                                <div class="panel-heading">
                                    <h3 class="panel-title">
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
                                            <?php echo $_SESSION['COMPROMISO'];?>
                                            </tbody>
                                        </table>
                                        <div class="text-right">Total Fase Compromiso: S/ <?php echo $_SESSION['COMPROMISOt'];?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Fase de devengado-->
                        <div class="container-fluid">
                            <div class="panel">
                                <div class="panel-heading">
                                    <h3 class="panel-title">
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
                                                <?php echo $_SESSION['DEVENGADO'];?>
                                            </tbody>
                                        </table>
                                        <div class="text-right" >Total Fase Devengado: S/ <?php echo $_SESSION['DEVENGADOt'];?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Fase de girado-->
                        <div class="container-fluid">
                            <div class="panel">
                                <div class="panel-heading">
                                    <h3 class="panel-title">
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
                                            <?php echo $_SESSION['GIRADO'];?>
                                            </tbody>
                                        </table>
                                        <div class="text-right">Total Fase Girado: S/ <?php echo $_SESSION['GIRADOt'];?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right"><strong>Total: S/ <?php echo $_SESSION['total'];?></strong></div>
                    </div>
                </div>
            </div>
    
    </section>