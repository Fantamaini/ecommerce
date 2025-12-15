
<header class="ec-main-header" id="header">
  <nav class="navbar navbar-static-top navbar-expand-lg">
    <!-- Sidebar toggle button -->
    <button id="sidebar-toggler" class="sidebar-toggle"></button>
    <!-- search form -->
    <div class="search-form d-lg-inline-block">
      <div class="input-group">
        <input type="text" name="query" id="search-input" class="form-control"
        placeholder="Chercher.." autofocus autocomplete="off" />
        <button type="button" name="search" id="search-btn" class="btn btn-flat">
          <i class="mdi mdi-magnify"></i>
        </button>
      </div>
      <div id="search-results-container">
        <ul id="search-results"></ul>
      </div>
    </div>

    <!-- navbar right -->
    <div class="navbar-right">
      <ul class="nav navbar-nav">
        <!-- User Account -->
        
        <li class="dropdown user-menu">
          <?php
          $aid=$_SESSION['odmsaid'];
          $sql="SELECT * from  tbladmin where ID=:aid";
          $query = $dbh -> prepare($sql);
          $query->bindParam(':aid',$aid,PDO::PARAM_STR);
          $query->execute();
          $results=$query->fetchAll(PDO::FETCH_OBJ);
          if($query->rowCount() > 0)
          {
            foreach($results as $row)
            { 
              ?>
              <button class="dropdown-toggle nav-link ec-drop" data-bs-toggle="dropdown" aria-expanded="false">
                <?php 
                if($row->Photo=="avatar15.jpg")
                { 
                  ?>
                  <img src="assets/img/user/user.png" class="user-image" alt="User Image" />
                  <?php 
                } else { 
                  ?>
                  <img class="user-image" alt="User Image" src="profileimages/<?php  echo $row->Photo;?>" alt=""> 
                  <?php 
                } ?>
                
              </button>
              <ul class="dropdown-menu dropdown-menu-right ec-dropdown-menu">
                <!-- User image -->

                <li class="dropdown-header">
                  <?php 
                  if($row->Photo=="avatar15.jpg")
                  { 
                    ?>
                    <img src="assets/img/user/user.png" class="img-circle" alt="User Image" />
                    <?php 
                  } else { 
                    ?>
                    <img class="img-circle" alt="User Image" src="profileimages/<?php  echo $row->Photo;?>" alt=""> 
                    <?php 
                  } ?>
                  
                  <div class="d-inline-block">
                    <?php  echo $row->FirstName;?>&nbsp;<?php  echo $row->LastName;?> <small class="pt-1"><?php  echo $row->Email;?></small>
                  </div>
                </li>
                
                <li>
                  <a href="user-profile.php">
                    <i class="mdi mdi-account"></i> Mon Profile
                  </a>
                </li>
                <li class="right-sidebar-in">
                  <a href="javascript:0"> <i class="mdi mdi-settings-outline"></i> Réglage</a>
                </li>
                <li class="dropdown-footer">
                  <a href="logout.php"> <i class="mdi mdi-logout"></i> déconnecter</a>
                </li>

              </ul>
              <?php
            }
          } ?>
        </li>
        <li class="dropdown notifications-menu custom-dropdown">
          <button class="dropdown-toggle notify-toggler custom-dropdown-toggler">
            <i class="mdi mdi-bell-outline"></i>
          </button>

          <div class="card card-default dropdown-notify dropdown-menu-right mb-0">
            <div class="card-header card-header-border-bottom px-3">
              <h2>Notifications</h2>
            </div>

            <div class="card-body px-0 py-0">
              <ul class="nav nav-tabs nav-style-border p-0 justify-content-between" id="myTab"
              role="tablist">
              <li class="nav-item mx-3 my-0 py-0">
                <a href="#" class="nav-link active pb-3" id="home2-tab"
                data-bs-toggle="tab" data-bs-target="#home2" role="tab"
                aria-controls="home2" aria-selected="true">Tous (10)</a>
              </li>

              <li class="nav-item mx-3 my-0 py-0">
                <a href="#" class="nav-link pb-3" id="profile2-tab" data-bs-toggle="tab"
                data-bs-target="#profile2" role="tab" aria-controls="profile2"
                aria-selected="false">Messages (5)</a>
              </li>

              <li class="nav-item mx-3 my-0 py-0">
                <a href="#" class="nav-link pb-3" id="contact2-tab" data-bs-toggle="tab"
                data-bs-target="#contact2" role="tab" aria-controls="contact2"
                aria-selected="false">Autre (5)</a>
              </li>
            </ul>

            <div class="tab-content" id="myTabContent3">
              <div class="tab-pane fade show active" id="home2" role="tabpanel"
              aria-labelledby="home2-tab">
              <ul class="list-unstyled" data-simplebar style="height: 360px">
                <li>
                  <a href="javscript:void(0)"
                  class="media media-message media-notification">
                  <div class="position-relative mr-3">
                    <img class="rounded-circle" src="assets/img/user/u2.jpg"
                    alt="Image">
                    <span class="status away"></span>
                  </div>
                  <div class="media-body d-flex justify-content-between">
                    <div class="message-contents">
                      <h4 class="title">Meriem</h4>
                      <p class="last-msg">Bonjour, comment vas-tu aujourd'hui ? J'ai hâte d'échanger avec toi sur les dernières nouveautés du projet.</p>

                      <span
                      class="font-size-12 font-weight-medium text-secondary">
                      <i class="mdi mdi-clock-outline"></i> il ya 30 min
                      ...
                    </span>
                  </div>
                </div>
              </a>
            </li>

            <li>
              <a href="javscript:void(0)"
              class="media media-message media-notification media-active">
              <div class="position-relative mr-3">
                <img class="rounded-circle" src="assets/img/user/u1.jpg"
                alt="Image">
                <span class="status active"></span>
              </div>
              <div class="media-body d-flex justify-content-between">
                <div class="message-contents">
                  <h4 class="title">Najlae</h4>
                  <p class="last-msg"> Le projet progresse bien et l'équipe avance avec détermination. Chaque contribution compte pour atteindre nos objectifs.</p>

                  <span
                  class="font-size-12 font-weight-medium text-white">
                  <i class="mdi mdi-clock-outline"></i> Maintenant...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">
            <div class="position-relative mr-3">
              <img class="rounded-circle" src="assets/img/user/u5.jpg"
              alt="Image">
              <span class="status away"></span>
            </div>
            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
                <h4 class="title">Fanta</h4>
                <p class="last-msg">Salut, j'espère que tout se passe bien. J'ai remarqué de belles avancées sur le projet, et je voulais te féliciter pour ton travail.</p>

                <span class="font-size-12 font-weight-medium text-secondary">
                  <i class="mdi mdi-clock-outline"></i> il ya une 1 heure...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification event-active">
            <div class="d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-info text-white">
              <i class="mdi mdi-calendar-check font-size-20"></i>
            </div>

            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
                <h4 class="title">Événement à venir ajouté</h4>
                <p class="last-msg font-size-14">03/Jan/2020 (13h -
                14h)</p>

                <span class="font-size-12 font-weight-medium text-secondary">
                  <i class="mdi mdi-clock-outline"></i> il ya 10 min...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li> 
          <a href="javscript:void(0)" class="media media-message media-notification">

            <div class="d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-warning text-white">
              <i class="mdi mdi-chart-areaspline font-size-20"></i>
            </div>

            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
                <h4 class="title">Rapport annuel des ventes</h4>

      <p class="last-msg font-size-14">
      Découvrez notre analyse complète des ventes de l'année écoulée. Les chiffres démontrent une croissance significative et des opportunités intéressantes.
    </p>


                <span class="font-size-12 font-weight-medium text-secondary">
                  <i class="mdi mdi-clock-outline"></i> il ya 1 heure...
               
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">

            <div class="d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-primary text-white">
              <i
              class="mdi mdi-account-multiple-check font-size-20"></i>
            </div>

            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
                <h4 class="title">nouvelle demande</h4>
                <p class="last-msg font-size-14">Ajouter Dany Jones comme
                  votre contact ne doit pas être protégé par un lien direct</p>

                <span
                class="my-1 btn btn-sm btn-success">Accepter</span>
                <span
                class="my-1 btn btn-sm btn-secondary">Supprimer</span>

                <span class="font-size-12 font-weight-medium text-secondary d-block">
                  <i class="mdi mdi-clock-outline"></i> il ya 5 min...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">

            <div class="d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-danger text-white">
              <i class="mdi mdi-server-network-off font-size-20"></i>
            </div>

            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
                <h4 class="title">Serveur surchargé</h4>
<p class="last-msg font-size-14">Le système est actuellement surchargé.
Veuillez réessayer plus tard. Merci de votre compréhension.</p>


                <span class="font-size-12 font-weight-medium text-secondary">
                  <i class="mdi mdi-clock-outline"></i> il ya 30 min...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">

            <div class="d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-purple text-white">
              <i class="mdi mdi-playlist-check font-size-20"></i>
            </div>

            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
               <h4 class="title">Tâche terminée</h4>
<p class="last-msg font-size-14">La tâche a été complétée avec succès. Vous pouvez désormais passer à l'étape suivante.</p>

                <span class="font-size-12 font-weight-medium text-secondary">
                  <i class="mdi mdi-clock-outline"></i>  il ya 2 heure...
                </span>
              </div>
            </div>
          </a>
        </li>
      </ul>
    </div>

    <div class="tab-pane fade" id="profile2" role="tabpanel" aria-labelledby="profile2-tab">
      <ul class="list-unstyled" data-simplebar style="height: 360px">
        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">
            <div class="position-relative mr-3">
              <img class="rounded-circle" src="assets/img/user/u6.jpg"
              alt="Image">
              <span class="status away"></span>
            </div>
            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
            <h4 class="title">Celia</h4>
<p class="last-msg">
  La mise en page a été soigneusement conçue pour offrir une expérience agréable.
  Restez concentré sur vos objectifs, et avancez avec détermination.
</p>


                <span class="font-size-12 font-weight-medium text-secondary">
                  <i class="mdi mdi-clock-outline"></i> il ya 1 heure...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">
            <div class="position-relative mr-3">
              <img class="rounded-circle" src="assets/img/user/u7.jpg"
              alt="Image">
              <span class="status away"></span>
            </div>
            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
             <h4 class="title">Najlae</h4>
<p class="last-msg">
  Optez pour la simplicité. Adaptez-vous avec souplesse et avancez avec assurance.  
  Dans chaque défi se cache une opportunité.
</p>


                <span class="font-size-12 font-weight-medium text-secondary">
                  <i class="mdi mdi-clock-outline"></i> il ya 1 heure...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification media-active">
            <div class="position-relative mr-3">
              <img class="rounded-circle" src="assets/img/user/u1.jpg"
              alt="Image">
              <span class="status active"></span>
            </div>
            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
               <h4 class="title">Jenelia</h4>
<p class="last-msg">Jenelia a été mise à jour avec succès. Vous pouvez consulter les dernières modifications effectuées.</p>

                <span class="font-size-12 font-weight-medium text-white">
                  <i class="mdi mdi-clock-outline"></i> Maintenant...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">
            <div class="position-relative mr-3">
              <img class="rounded-circle" src="assets/img/user/u2.jpg"
              alt="Image">
              <span class="status away"></span>
            </div>
            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
              <h4 class="title">Fanta</h4>
<p class="last-msg">
  La passion guide nos choix, l’excellence façonne nos actions.  
  Chaque détail compte, chaque moment a son importance.
</p>

                <span class="font-size-12 font-weight-medium text-secondary">
                  <i class="mdi mdi-clock-outline"></i> il ya 1 heure...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">
            <div class="position-relative mr-3">
              <img class="rounded-circle" src="assets/img/user/u5.jpg"
              alt="Image">
              <span class="status away"></span>
            </div>
            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
              <h4 class="title">Meryem</h4>
<p class="last-msg">
  La douceur et la détermination font naître les plus belles réussites.  
  Chaque pas compte, chaque rêve mérite d’être suivi.
</p>


                <span class="font-size-12 font-weight-medium text-secondary">
                  <i class="mdi mdi-clock-outline"></i>il ya 1 heure...
                </span>
              </div>
            </div>
          </a>
        </li>
      </ul>
    </div>

    <div class="tab-pane fade" id="contact2" role="tabpanel" aria-labelledby="contact2-tab">
      <ul class="list-unstyled" data-simplebar style="height: 360px">
        <li>
          <a href="javscript:void(0)" class="media media-message media-notification event-active">

            <div class="d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-info text-white">
              <i class="mdi mdi-calendar-check font-size-20"></i>
            </div>

            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
              <h4 class="title">Événement à venir ajouté</h4>
<p class="last-msg font-size-14">03/04/2025 (13h - 14h)</p>


                <span class="font-size-12 font-weight-medium text-secondary">
                  <i class="mdi mdi-clock-outline"></i>il ya 10 min...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">

            <div class="d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-warning text-white">
              <i class="mdi mdi-chart-areaspline font-size-20"></i>
            </div>

            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
              <h4 class="title">Nouveau rapport de ventes</h4>
            <p class="last-msg font-size-14">
              Découvrez notre analyse détaillée des performances commerciales récentes et les tendances à venir.
            </p>
            <span class="font-size-12 font-weight-medium text-secondary">
              <i class="mdi mdi-clock-outline"></i> il y a 1 heure...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">

            <div class="d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-primary text-white">
              <i class="mdi mdi-account-multiple-check font-size-20"></i>
            </div>

            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
                <h4 class="title">Nouvelle demande</h4>
            <p class="last-msg font-size-14">
              Ajoutez youssef à vos contacts. Veuillez choisir d'accepter ou de refuser cette demande.
            </p>
            <span class="my-1 btn btn-sm btn-success">Accepter</span>
            <span class="my-1 btn btn-sm btn-secondary">Supprimer</span>
            <span class="font-size-12 font-weight-medium text-secondary d-block">
              <i class="mdi mdi-clock-outline"></i> il y a 5 min...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">

            <div class="d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-danger text-white">
              <i class="mdi mdi-server-network-off font-size-20"></i>
            </div>

            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
                <h4 class="title">Serveur surchargé</h4>
            <p class="last-msg font-size-14">
              Le serveur rencontre actuellement une surcharge importante, ce qui ralentit son fonctionnement. Une vérification rapide est recommandée.
            </p>
            <span class="font-size-12 font-weight-medium text-secondary">
              <i class="mdi mdi-clock-outline"></i> il y a 30 min...
                </span>
              </div>
            </div>
          </a>
        </li>

        <li>
          <a href="javscript:void(0)" class="media media-message media-notification">

            <div class="d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-purple text-white">
              <i class="mdi mdi-playlist-check font-size-20"></i>
            </div>

            <div class="media-body d-flex justify-content-between">
              <div class="message-contents">
                <h4 class="title">Tâche terminée</h4>
                <p class="last-msg font-size-14">  La tâche a été finalisée avec succès, assurant le bon déroulement des opérations.</p>

                <span class="font-size-12 font-weight-medium text-secondary">
                  <i class="mdi mdi-clock-outline"></i>il ya 2 heure...
              
                </span>
              </div>
            </div>
          </a>
        </li>
      </ul>
    </div>

    <ul class="dropdown-menu dropdown-menu-right d-none">
      <li class="dropdown-header">Vous avez 5 notifications</li>
      <li>
        <a href="#">
          <i class="mdi mdi-account-plus"></i> Nouvel utilisateur enregistré
          <span class=" font-size-12 d-inline-block float-right"><i
            class="mdi mdi-clock-outline"></i> 10h
          </span>
        </a>
      </li>
      <li>
        <a href="#">
          <i class="mdi mdi-account-remove"></i> Utilisateur supprimé
          <span class=" font-size-12 d-inline-block float-right"><i
            class="mdi mdi-clock-outline"></i> 07h
          </span>
        </a>
      </li>
      <li>
        <a href="#">
          <i class="mdi mdi-chart-areaspline"></i> Rapport de ventes prêt
          <span class=" font-size-12 d-inline-block float-right"><i
            class="mdi mdi-clock-outline"></i> 12h
          </span>
        </a>
      </li>
      <li>
        <a href="#">
          <i class="mdi mdi-account-supervisor"></i> Nouveau client
          <span class=" font-size-12 d-inline-block float-right"><i
            class="mdi mdi-clock-outline"></i> 10h
          </span>
        </a>
      </li>
      <li>
        <a href="#">
          <i class="mdi mdi-server-network-off"></i> Serveur surchargé
          <span class=" font-size-12 d-inline-block float-right"><i
            class="mdi mdi-clock-outline"></i> 05h
          </span>
        </a>
      </li>
      <li class="dropdown-footer">
        <a class="text-center" href="#"> Voir tout</a>
      </li>
    </ul>
    <li class="right-sidebar-in right-sidebar-2-menu">
      <i class="mdi mdi-settings-outline mdi-spin"></i>
    </li>
  </nav>
</header>
