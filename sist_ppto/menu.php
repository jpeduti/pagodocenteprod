<style>
.li a{
	color:#00FFFF;
}
</style>
<header id="header" class="transparent-header full-header" data-sticky-class="not-dark">

			<div id="header-wrap" style="background-color: #555555;">

				<div class="container clearfix">

					<div id="primary-menu-trigger"><i class="icon-reorder"></i></div>

					

					<!-- Primary Navigation
					============================================= -->
					
					<nav id="primary-menu" style="float: left;">
						<ul>
							<li><a href="#" onclick="return false;"><div style="color: #FFFFFF;">Operacion</div></a>
								<ul>
									
									<!--<li><a href="opex.php"><div>Costos y Gastos Operacionales</div></a></li>
									<li><a href="operacionales.php"><div>Ingresos Operacionales</div></a></li>-->
									<li><a href="ingresos.php"><div>Ingresos Programas Carreras</div></a></li>
								</ul>
							</li>
							<?php
							if($_SESSION["id_usuario"]==33 or $_SESSION["id_usuario"]==37 or $_SESSION["id_usuario"]==179 or $_SESSION["id_usuario"]==54 or $_SESSION["id_usuario"]==35 or $_SESSION["id_usuario"]==156 or $_SESSION["id_usuario"]==65 or $_SESSION["id_usuario"]==192 or $_SESSION["id_usuario"]==142 or $_SESSION["id_usuario"]==140 or $_SESSION["id_usuario"]==138){
							?>
							<li><a href="index.php" onclick="return false;"><div style="color: #FFFFFF;">Inicio</div></a></li>
							<?php
							if($_SESSION["perfil"]=='admin'){
							?>
							<li><a href="#" onclick="return false;"><div style="color: #FFFFFF;">Administracion</div></a>
								<ul>
									<li><a href="carreras.php"><div>Carreras</div></a></li>
									<li><a href="descripciones.php"><div>Categorias</div></a></li>
									<li><a href="cecos.php"><div>Centros de Costos</div></a></li>
									<li><a href="cuentas_contables.php"><div>Cuentas Contables</div></a></li>
									<li><a href="proyectos.php"><div>Proyectos</div></a></li>
									<!--<li><a href="perfiles.php"><div>Perfiles</div></a></li>-->
									<li><a href="usuarios.php"><div>Usuarios</div></a></li>
									<li><a href="versiones.php"><div>Versiones</div></a></li>
								</ul>
							</li>
							<?php
							}
							?>
							<li><a href="#" onclick="return false;"><div style="color: #FFFFFF;">Operacion</div></a>
								<ul>
									<li><a href="opex.php"><div>Costos y Gastos Operacionales</div></a></li>
									<li><a href="capex.php"><div>Proyectos de Inversión</div></a></li>
									<li><a href="ingresos.php"><div>Ingresos Programas Carreras</div></a></li>

									<li><a href="operacionales.php"><div>Ingresos Operacionales</div></a></li>
									<?php
									if($_SESSION["perfil"]=='admin'){
									?>
									<li><a href="no_operacionales.php"><div>Ingresos No Operacionales</div></a></li>
									<!--<li><a href="cierre_versiones.php"><div>Cierre de Versiones</div></a></li>-->
									<?php
									}
									?>

								</ul>
							</li>
							<?php
							}
							?>
							<li><a href="#" onclick="return false;"><div style="color: #FFFFFF;">Informes</div></a>
								<ul>
									<li><a href="informe.php"><div>Informe</div></a></li>
									<li><a href="presupuesto_consolidado.php"><div>Presupuesto Consolidado</div></a></li>
									<li><a href="informe_carreras.php"><div>Informe Alumnos Por Carreras</div></a></li>
									<li><a href="informe_sede.php"><div>Informe Sede</div></a></li>
									<li><a href="manuales/"><div><img src="images/help.png">Manuales</div></a></li>
								</ul>
							</li>
							
						</ul>
		
					</nav><!-- #primary-menu end -->
					<!-- Logo

					============================================= -->
					
					<div id="logo" style="float: right;">
						<a href="index.php" class="standard-logo" data-dark-logo="<?php echo cLogo;?>"><img src="<?php echo cLogo;?>"></a>
						<a href="index.php" class="retina-logo" data-dark-logo="<?php echo cLogo;?>"><img src="<?php echo cLogo;?>"></a>
						<!--<a href="index.php" class="standard-logo" data-dark-logo="images/logo_ok.png"><img src="images/logo_ok.png"></a>
						<a href="index.php" class="retina-logo" data-dark-logo="images/logo_ok.png"><img src="images/logo_ok.png"></a>-->

					</div><!-- #logo end -->

				</div>

			</div>

		</header><!-- #header end -->