
			<div class="header-left">
				<a href="../index.php" class="logo">
					<img src="../../img/Logo - iVoneERP.jpg" width="140">
				</a>
			</div>
			<a id="toggle_btn" href="javascript:void(0);"><i class="fa fa-bars"></i></a>
            <a id="mobile_btn" class="mobile_btn float-left" href="#sidebar"><i class="fa fa-bars"></i></a>
            <ul class="nav user-menu float-right">
                <li class="nav-item dropdown has-arrow">
                    <a href="#" class="dropdown-toggle nav-link user-link" data-toggle="dropdown">
                        <span class="user-img">
							
							<span class="status online"></span>
						</span>
						<span><?php echo $_SESSION['nomeUsuario']; ?></span>
                    </a>
					<div class="dropdown-menu">
						<a class="dropdown-item" href="../../">Sair</a>
					</div>
                </li>
            </ul>
            <div class="dropdown mobile-user-menu float-right">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="../../">Sair</a>
                </div>
            </div>