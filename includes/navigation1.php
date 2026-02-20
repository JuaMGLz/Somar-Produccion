<header>
    <nav class="nav-menu">
        <a  class="" href="index.php"><img src="https://static.wixstatic.com/media/1b6891_e53d939457684f2ea97a4aa32d2e14de~mv2.png" class="logo-nav"></a>
        <a href="#" data-target="slide-out" class="sidenav-trigger icon-menu"><i class="material-icons icon-img">menu</i></a>
    </nav>
    <div class="side-menu">
       <ul id="slide-out" class="sidenav">
           <li>
               <div class="user-view">
                   <div class="background">
                        <img class="img-back" src="https://static.wixstatic.com/media/1b6891_e53d939457684f2ea97a4aa32d2e14de~mv2.png">
                   </div>
                   <a href="#user"><img class="circle img-profile" src="<?php  echo $user->getfoto()?>"></a>
                   <p class="info-profile" style="color:#fff"><b><?php  echo $user->getNombre()?></b></p>
                </div>

                <?php  echo $user->misRPTS()?>
                <hr>
               <li class=" cerrar-sesion"><a class="info-menu " href="includes/logout.php"><b>Cerrar sesión</b></a></li>
               <hr>
           </li>   
       </ul>
    </div>
</header>