<?php
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();

	if (empty($_SESSION['nom']) || !in_array($_SESSION['level'] ?? '', ['user', 'admin'], true)) {
		header('Location: index.php');
		exit;
	}
	if (!is_file(__DIR__.'/include/fonction_digicode.php') || !is_file(__DIR__.'/include/fonctionVerifCode.php')) {
		header('Location: reservations.php');
		exit;
	}
	// inclusion des paramètres et de la bibliothéque de fonctions ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_parametres.php');
    
	// connexion du serveur web à la base MySQL ("include_once" peut être remplacé par "require_once")
	include_once ('include/_inc_connexion.php');

	include_once ('include/fonction_digicode.php');
	include_once ('include/fonctionVerifCode.php');
?>
<!DOCTYPE HTML> 
<html lang="fr">
	   
  <head>
    <title>Maison des Ligues</title>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <link href="./styles/style.css" rel="stylesheet" type="text/css" />
  </head>
  
  <body>
	<div id="entete">
		<img src="images/logo.jpg">
	</div>
  		
	<div id="menu">
		<?php include("menu.php"); ?>
	</div>
	
	<div id="pagegestionD">
	<?php	

		//fonction qui affiche le digicode
		$resultat = getAllDigicode();
		

		$userDigit = getUserDigicode($_SESSION['nom']);
		// $ligne = $userDigit->fetch();
		// var_dump($ligne);
		// while($ligne){
		// 	echo $ligne->room_name;
		// 	echo $ligne->digicode;
		// $ligne = $userDigit->fetch();
		// }

		
		//var_dump($resultat);

	
				
			
				if ($_SESSION['level'] === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST'
					&& ($_GET['action'] ?? '') === 'modifierDigicode') {
					regénerationDigit();
				// header("Location: digicodes.php");
			}
				
					
					
			

	?>		

	
		<div style="clear:both"></div>
			<table>
				<tr>
					<td>
						Nom : <?php echo $_SESSION['nom']; ?>
					</td>
				</tr>
				<tr>
					<td>
						Niveau : <?php echo $_SESSION['level']; ?>
					</td>
				</tr>
				<tr>
				<td>
				<table>
			<?php 
						
						if($_SESSION['level'] == "admin"){?>
							
							<table>
								<tr>
									<table>
										<thead>
											<tr>
												<th>Nom de salle</th>
												<th>Digicode</th>
											</tr>
										</thead>
										<?php
											$ligne = $resultat->fetch();
											while($ligne) { ?>
											<tr>
												<td><?php echo utf8_encode($ligne->room_name); ?></td>
												<td><?php echo utf8_encode($ligne->digicode); ?></td>
											</tr>
								
										<?php 
										$ligne = $resultat->fetch();		  }//fin de l'afichage des salles et des digicode 
										?> 

										<td>
										<form action="digicodes.php?action=modifierDigicode"  method="post"> 
											<input type="submit" value="regeneration">
										</form>
										</td>
										
								
							</table>
<?php
										  
							
							}//fin de la partie admin
							elseif($_SESSION['level'] == 'user' ){
							?>
								Vos réservations : 
							<?php
											$ligne1 = $userDigit->fetch();
											while($ligne1) { ?>
												<tr>
												<td>Nom de la salle :</td>
												<td><?php echo utf8_encode ($ligne1-> room_name)?></td>
											</tr>
											<tr>
												<td>Date de réservation    </td>
												<td> du <?php echo utf8_encode ($ligne1-> Debut)?> au <?php echo utf8_encode ($ligne1-> Fin)?></td>
											</tr>
											<tr>
												<td>Digicode : </td>
												<td><?php echo utf8_encode ($ligne1-> digicode)?></td>
											</tr>
		
								
										<?php 
										$ligne1 = $userDigit->fetch();		  }//fin de l'afichage des salles et des digicode 
										
									
							
									

								

							}

					?>
			
						
							
							
			
			</table>
				</td>
				</tr>
				
			</table>
			
			   	 
			
		<div style="clear:both"></div>
					
	</div>

	<script>
function maFonction() {
  var div = document.getElementById("maDIV");
  if (div.style.display === "none") {
    div.style.display = "block";
  } else {
    div.style.display = "none";
  }
}
</script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha256-4+XzXVhsDmqanXGHaHvgh1gMQKX40OUvDEBTu8JcmNs=" crossorigin="anonymous"></script>
   </body>
</html>